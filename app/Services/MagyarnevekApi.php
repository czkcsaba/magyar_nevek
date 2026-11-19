<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Itt történik az összes kommunikáció a magyarnevek.hu API-val.
 * Az API-kulcs nem kerül bele a weboldal HTML-kódjába.
 */
class MagyarnevekApi
{
    private function leker(string $vegPont, array $szurok = []): array
    {
        $clientId = config('magyarnevek.client_id');
        $apiKey = config('magyarnevek.api_key');

        if (empty($clientId) || empty($apiKey)) {
            throw new RuntimeException('Hiányzik a MAGYARNEVEK_CLIENT_ID vagy a MAGYARNEVEK_API_KEY a .env fájlból.');
        }

        $fejlecek = [
            'x-client-id' => $clientId,
            'x-api-key' => $apiKey,
        ];

        // Csak akkor küldünk Origin fejlécet, ha a szolgáltatónál engedélyezett.
        if (config('magyarnevek.origin')) {
            $fejlecek['Origin'] = config('magyarnevek.origin');
        }

        $url = rtrim(config('magyarnevek.base_url'), '/') . '/' . ltrim($vegPont, '/');

        $valasz = Http::withHeaders($fejlecek)
            ->acceptJson()
            ->timeout(15)
            ->get($url, $szurok);

        if (!$valasz->successful()) {
            $kod = $valasz->status();

            if ($kod == 404) {
                throw new RuntimeException('A kért név vagy adat nem található (404).', 404);
            }
            if ($kod == 403) {
                throw new RuntimeException('API hozzáférés megtagadva (403). Ellenőrizd a kulcsot és az engedélyezett Origin domaint.', 403);
            }
            if ($kod == 401) {
                throw new RuntimeException('Hibás API azonosító vagy kulcs (401).', 401);
            }
            if ($kod == 429) {
                throw new RuntimeException('Túl sok API-kérés (429). Próbáld újra később.', 429);
            }

            throw new RuntimeException('API hiba történt. HTTP-kód: ' . $kod, $kod);
        }

        $adatok = $valasz->json();

        if (!is_array($adatok)) {
            throw new RuntimeException('Az API nem érvényes JSON adatot adott vissza.');
        }

        return $adatok;
    }

    // 1. GET /names – lapozható névlista
    public function nevek(array $szurok = []): array
    {
        return $this->leker('names', $szurok);
    }

    // 2. GET /names/{name} – név részletei
    public function nev(string $nev): array
    {
        return $this->leker('names/' . rawurlencode($nev), ['fields' => '*']);
    }

    // 3. GET /namedays/{name} – névnapok
    public function nevnapok(string $nev): array
    {
        return $this->leker('namedays/' . rawurlencode($nev));
    }

    // 4. GET /name-forms/{name} – történelmi névalakok
    public function nevalakok(string $nev): array
    {
        return $this->leker('name-forms/' . rawurlencode($nev));
    }

    // 5. GET /stats – statisztikák
    public function statisztika(array $szurok = []): array
    {
        return $this->leker('stats', $szurok);
    }

    // 6. GET /search – összetett keresés
    public function kereses(array $szurok = []): array
    {
        return $this->leker('search', $szurok);
    }
}
