<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Throwable;

class NevController extends Controller
{
    private const LISTA_SZUROK = [
        'firstLetter', 'sex', 'certificate', 'group',
        'search', 'searchIn', 'limit', 'fields',
    ];

    private const KERESES_SZUROK = [
        'q', 'sex', 'certificate', 'group',
        'nameStart', 'nameEnd', 'descContains',
        'vhLow', 'vhMixed', 'vhHigh',
        'containVowels', 'containVowelsOnly',
        'containConsonants', 'containConsonantsOnly',
        'syllableMin', 'syllableMax',
        'namedayFrom', 'namedayTo',
        'limit', 'fields',
    ];

    // Nevek listazasa
    public function index(Request $request)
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

        $szurok = $this->szurok(
            $request, self::LISTA_SZUROK
        );

        $szurok['limit'] = $szurok['limit'] ?? '20';
        $szurok['fields'] = $szurok['fields'] ?? '*';

        $lista = $this->lapozhatoLista(
            $request, 'names', $szurok
        );

        return view('names.index', array_merge($lista, [
            'szurok' => $szurok,
        ]));
    }

    // Egy nev reszletes adatainak megjelenitese
    public function reszletek(string $name)
    {
        $nev = null;
        $nevnapok = null;
        $nevalakok = null;
        $hibak = [];

        $kodoltNev = rawurlencode($name);

        try {
            $response = Http::api()
                ->get('/names/' . $kodoltNev, [
                    'fields' => '*',
                ]);

            $nev = $this->getAdatok($response);

        } catch (Throwable $hiba) {
            $hibak['nev'] = $this->hibaUzenet($hiba);
        }

        if ($nev !== null) {

            try {
                $response = Http::api()
                    ->get('/namedays/' . $kodoltNev);

                $nevnapok = $this->getAdatok($response);

            } catch (Throwable $hiba) {
                $hibak['nevnapok'] =
                    $this->hibaUzenet($hiba);
            }

            try {
                $response = Http::api()
                    ->get('/name-forms/' . $kodoltNev);

                $nevalakok = $this->getAdatok($response);

            } catch (Throwable $hiba) {
                $hibak['nevalakok'] =
                    $this->hibaUzenet($hiba);
            }
        }

        return response()->view('names.detail', [
            'name' => $name,
            'nev' => $nev,
            'nevnapok' => $nevnapok,
            'nevalakok' => $nevalakok,
            'hibak' => $hibak,
        ], $nev === null ? 404 : 200);
    }

    // Osszetett kereses
    public function kereses(Request $request)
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
            'namedayFrom' => [
                'nullable', 'regex:/^\d{1,2}-\d{1,2}$/'
            ],
            'namedayTo' => [
                'nullable', 'regex:/^\d{1,2}-\d{1,2}$/'
            ],
            'limit' => 'nullable|integer|between:1,20',
            'fields' => 'nullable|string|max:200',
            'page' => 'nullable|integer|min:1|max:1000',
        ]);

        $szurok = $this->szurok(
            $request, self::KERESES_SZUROK
        );

        $vanKereses = count(array_diff(
            array_keys($szurok), ['limit', 'fields']
        )) > 0;

        $szurok['limit'] = $szurok['limit'] ?? '20';
        $szurok['fields'] = $szurok['fields'] ?? '*';

        $lista = [
            'elemek' => null,
            'oldal' => 1,
            'vanKovetkezo' => false,
            'hiba' => null,
        ];

        if ($vanKereses) {
            $lista = $this->lapozhatoLista(
                $request, 'search', $szurok
            );
        }

        return view('names.search', array_merge($lista, [
            'szurok' => $szurok,
            'vanKereses' => $vanKereses,
        ]));
    }

    // Statisztika
    public function statisztika(Request $request)
    {
        $request->validate([
            'name' => 'nullable|string|max:200',
            'year' => 'nullable|string|max:30',
            'compare' => 'nullable|string|max:100',
            'sex' => 'nullable|in:1,2,3',
            'limit' => 'nullable|integer|between:1,20',
        ]);

        $szurok = $this->szurok($request, [
            'name', 'year', 'compare', 'sex', 'limit'
        ]);

        $vanKereses = count(array_diff(
            array_keys($szurok), ['limit']
        )) > 0;

        $szurok['limit'] = $szurok['limit'] ?? '20';

        $adatok = null;
        $hiba = null;

        if ($vanKereses) {

            try {
                $response = Http::api()
                    ->get('/stats', $szurok);

                $valasz = $this->getAdatok($response);

                $adatok = $valasz['data'] ?? [];

            } catch (Throwable $kivetel) {
                $hiba = $this->hibaUzenet($kivetel);
            }
        }

        return view('names.stats', [
            'szurok' => $szurok,
            'vanKereses' => $vanKereses,
            'adatok' => $adatok,
            'hiba' => $hiba,
        ]);
    }

    // Szurok osszegyujtese
    private function szurok(
        Request $request, array $engedelyezett
    ): array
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

    // Lapozhato lista lekerese
    private function lapozhatoLista(
        Request $request, string $tipus, array $szurok
    ): array
    {
        $oldal = (int) $request->query('page', 1);

        $kulcs = 'magyarnevek_lap_' . hash(
            'sha256', json_encode([$tipus, $szurok])
        );

        $tokenek = session($kulcs, [1 => null]);

        if ($oldal > 1 && !isset($tokenek[$oldal])) {
            return [
                'elemek' => [],
                'oldal' => 1,
                'vanKovetkezo' => false,
                'hiba' => 'Ez az oldal még nincs betöltve.',
            ];
        }

        if ($oldal > 1) {
            $szurok['pageToken'] = $tokenek[$oldal];
        }

        try {

            $response = Http::api()
                ->get('/' . $tipus, $szurok);

            $valasz = $this->getAdatok($response);

            $kovetkezoToken =
                $valasz['nextPageToken'] ?? null;

            $vanKovetkezo =
                is_string($kovetkezoToken)
                && $kovetkezoToken !== '';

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
                'elemek' => [],
                'oldal' => $oldal,
                'vanKovetkezo' => false,
                'hiba' => $this->hibaUzenet($hiba),
            ];
        }
    }

    // JSON valasz feldolgozasa
    private function getAdatok($response): array
    {
        if (!$response->successful()) {

            $kod = $response->status();

            if ($kod == 404) {
                throw new RuntimeException(
                    'A kért név vagy adat nem található.'
                );
            }

            if ($kod == 401) {
                throw new RuntimeException(
                    'Hibás API azonosító vagy kulcs.'
                );
            }

            if ($kod == 403) {
                throw new RuntimeException(
                    'Az API hozzáférés megtagadva.'
                );
            }

            if ($kod == 429) {
                throw new RuntimeException(
                    'Túl sok API-kérés.'
                );
            }

            throw new RuntimeException(
                'API hiba történt. HTTP-kód: ' . $kod
            );
        }

        $adatok = $response->json();

        if (!is_array($adatok)) {
            throw new RuntimeException(
                'Az API nem érvényes JSON adatot adott vissza.'
            );
        }

        return $adatok;
    }

    // Hibauzenet kezelese
    private function hibaUzenet(Throwable $hiba): string
    {
        if ($hiba instanceof RuntimeException) {
            return $hiba->getMessage();
        }

        return 'Nem sikerült kapcsolódni az API-hoz.';
    }
}