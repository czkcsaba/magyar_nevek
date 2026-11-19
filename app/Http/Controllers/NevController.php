<?php

namespace App\Http\Controllers;

use App\Services\MagyarnevekApi;
use Illuminate\Http\Request;
use RuntimeException;
use Throwable;

class NevController extends Controller
{
    // A listázásnál engedélyezett API-szűrők.
    private const LISTA_SZUROK = [
        'firstLetter', 'sex', 'certificate', 'group',
        'search', 'searchIn', 'limit', 'fields',
    ];

    // Az összetett keresés valamennyi dokumentált szűrője.
    private const KERESES_SZUROK = [
        'q', 'sex', 'certificate', 'group', 'nameStart', 'nameEnd',
        'descContains', 'vhLow', 'vhMixed', 'vhHigh',
        'containVowels', 'containVowelsOnly',
        'containConsonants', 'containConsonantsOnly',
        'syllableMin', 'syllableMax', 'namedayFrom', 'namedayTo',
        'limit', 'fields',
    ];

    public function index(Request $request, MagyarnevekApi $api)
    {
        $request->validate([
            'firstLetter' => 'nullable|string|max:2',
            'sex' => 'nullable|in:1,2,3',
            'certificate' => 'nullable|in:true,false',
            'group' => 'nullable|in:0,1,2,3,4,100,200',
            'search' => 'nullable|string|max:100',
            'searchIn' => 'nullable|in:name,all',
            'limit' => 'nullable|integer|between:1,20',
            'fields' => 'nullable|string|max:200',
            'page' => 'nullable|integer|min:1|max:1000',
        ]);

        $szurok = $this->szurok($request, self::LISTA_SZUROK);
        $szurok['limit'] = $szurok['limit'] ?? '20';
        $szurok['fields'] = $szurok['fields'] ?? '*';

        $lista = $this->lapozhatoLista($request, $api, 'names', $szurok);

        return view('names.index', array_merge($lista, [
            'szurok' => $szurok,
        ]));
    }

    public function reszletek(string $name, MagyarnevekApi $api)
    {
        // A részletek három különböző API-végpontról érkeznek.
        $nev = null;
        $nevnapok = null;
        $nevalakok = null;
        $hibak = [];

        try {
            $nev = $api->nev($name);
        } catch (Throwable $hiba) {
            $hibak['nev'] = $this->hibaUzenet($hiba);
        }

        // Ha a fő végpont 404-et ad, a másik kettőre nincs szükség.
        if ($nev !== null) {
            try {
                $nevnapok = $api->nevnapok($name);
            } catch (Throwable $hiba) {
                $hibak['nevnapok'] = $this->hibaUzenet($hiba);
            }

            try {
                $nevalakok = $api->nevalakok($name);
            } catch (Throwable $hiba) {
                $hibak['nevalakok'] = $this->hibaUzenet($hiba);
            }
        }

        return response()->view('names.detail', compact(
            'name', 'nev', 'nevnapok', 'nevalakok', 'hibak'
        ), $nev === null ? 404 : 200);
    }

    public function kereses(Request $request, MagyarnevekApi $api)
    {
        $request->validate([
            'q' => 'nullable|string|max:100',
            'sex' => 'nullable|in:1,2,3',
            'certificate' => 'nullable|in:true,false',
            'group' => 'nullable|integer|min:0|max:9999',
            'nameStart' => 'nullable|string|max:100',
            'nameEnd' => 'nullable|string|max:100',
            'descContains' => 'nullable|string|max:100',
            'vhLow' => 'nullable|in:true',
            'vhMixed' => 'nullable|in:true',
            'vhHigh' => 'nullable|in:true',
            'containVowels' => 'nullable|string|max:100',
            'containVowelsOnly' => 'nullable|in:true',
            'containConsonants' => 'nullable|string|max:100',
            'containConsonantsOnly' => 'nullable|in:true',
            'syllableMin' => 'nullable|integer|min:1|max:50',
            'syllableMax' => 'nullable|integer|min:1|max:50',
            'namedayFrom' => ['nullable', 'regex:/^\d{1,2}-\d{1,2}$/'],
            'namedayTo' => ['nullable', 'regex:/^\d{1,2}-\d{1,2}$/'],
            'limit' => 'nullable|integer|between:1,20',
            'fields' => 'nullable|string|max:200',
            'page' => 'nullable|integer|min:1|max:1000',
        ]);

        $szurok = $this->szurok($request, self::KERESES_SZUROK);
        $vanKereses = count(array_diff(array_keys($szurok), ['limit', 'fields'])) > 0;
        $szurok['limit'] = $szurok['limit'] ?? '20';
        $szurok['fields'] = $szurok['fields'] ?? '*';

        $lista = ['elemek' => null, 'oldal' => 1, 'vanKovetkezo' => false, 'hiba' => null];

        // Az API-nak minimum egy valódi szűrő kell a /search végpontnál.
        if ($vanKereses) {
            $lista = $this->lapozhatoLista($request, $api, 'search', $szurok);
        }

        return view('names.search', array_merge($lista, [
            'szurok' => $szurok,
            'vanKereses' => $vanKereses,
        ]));
    }

    public function statisztika(Request $request, MagyarnevekApi $api)
    {
        $request->validate([
            'name' => 'nullable|string|max:200',
            'year' => 'nullable|string|max:30',
            'compare' => 'nullable|string|max:100',
            'sex' => 'nullable|in:1,2,3',
            'limit' => 'nullable|integer|between:1,20',
        ]);

        $szurok = $this->szurok($request, ['name', 'year', 'compare', 'sex', 'limit']);
        $vanKereses = count(array_diff(array_keys($szurok), ['limit'])) > 0;
        $szurok['limit'] = $szurok['limit'] ?? '20';
        $adatok = null;
        $hiba = null;

        if ($vanKereses) {
            try {
                $valasz = $api->statisztika($szurok);
                $adatok = $valasz['data'] ?? [];
            } catch (Throwable $kivetel) {
                $hiba = $this->hibaUzenet($kivetel);
            }
        }

        return view('names.stats', compact('szurok', 'vanKereses', 'adatok', 'hiba'));
    }

    /** Csak a ténylegesen megadott szűrőket küldjük tovább az API-nak. */
    private function szurok(Request $request, array $engedelyezett): array
    {
        $eredmeny = [];

        foreach ($engedelyezett as $mezo) {
            $ertek = $request->query($mezo);

            if (is_string($ertek) && trim($ertek) !== '') {
                $eredmeny[$mezo] = trim($ertek);
            }
        }

        return $eredmeny;
    }

    /**
     * A magyarnevek.hu nem oldalszámot, hanem pageToken-t használ.
     * A tokeneket a Laravel munkamenetében tároljuk, így van Előző/Következő gomb.
     */
    private function lapozhatoLista(Request $request, MagyarnevekApi $api, string $tipus, array $szurok): array
    {
        $oldal = (int) $request->query('page', 1);
        $kulcs = 'magyarnevek_lap_' . hash('sha256', json_encode([$tipus, $szurok]));
        $tokenek = session($kulcs, [1 => null]);

        // Ha valaki direkt egy olyan oldal URL-jét nyitja meg,
        // amelynek a tokenje még nincs a munkamenetében, az első oldalra jut.
        if ($oldal > 1 && !isset($tokenek[$oldal])) {
            return [
                'elemek' => [], 'oldal' => 1,
                'vanKovetkezo' => false,
                'hiba' => 'Ez az oldal még nincs betöltve. Kérlek, lapozz az első oldalról!',
            ];
        }

        if ($oldal > 1) {
            $szurok['pageToken'] = $tokenek[$oldal];
        }

        try {
            $valasz = $tipus === 'search'
                ? $api->kereses($szurok)
                : $api->nevek($szurok);

            $kovetkezoToken = $valasz['nextPageToken'] ?? null;
            $vanKovetkezo = is_string($kovetkezoToken) && $kovetkezoToken !== '';

            if ($vanKovetkezo) {
                $tokenek[$oldal + 1] = $kovetkezoToken;
            } else {
                unset($tokenek[$oldal + 1]);
            }

            session([$kulcs => $tokenek]);

            return [
                'elemek' => $valasz['data'] ?? [],
                'oldal' => $oldal,
                'vanKovetkezo' => $vanKovetkezo,
                'hiba' => null,
            ];
        } catch (Throwable $hiba) {
            return [
                'elemek' => [], 'oldal' => $oldal,
                'vanKovetkezo' => false,
                'hiba' => $this->hibaUzenet($hiba),
            ];
        }
    }

    private function hibaUzenet(Throwable $hiba): string
    {
        return $hiba instanceof RuntimeException
            ? $hiba->getMessage()
            : 'Nem sikerült kapcsolódni az API-hoz. Ellenőrizd az internetkapcsolatot és a beállításokat.';
    }
}
