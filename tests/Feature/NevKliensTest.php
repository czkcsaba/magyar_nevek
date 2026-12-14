<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class NevKliensTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.api.base_uri' => 'https://magyarnevek.hu/api/v1',
            'services.api.client_id' => 'teszt-azonosito',
            'services.api.api_key' => 'teszt-kulcs',
            'services.api.origin' => null,
        ]);
    }   

    public function test_nevlista_megjelenik_es_elkuldi_a_szuroket(): void
    {
        Http::fake([
            'https://magyarnevek.hu/api/v1/names*' => Http::response([
                'data' => [
                    ['name' => 'Attila', 'sex' => 1, 'certificate' => true],
                ],
                'nextPageToken' => null,
            ]),
        ]);

        $this->get('/nevek?sex=1&limit=5')
            ->assertOk()
            ->assertSee('Attila');

        Http::assertSent(function ($keres) {
            return str_contains($keres->url(), '/api/v1/names')
                && str_contains($keres->url(), 'sex=1')
                && str_contains($keres->url(), 'limit=5')
                && $keres->hasHeader('x-client-id', 'teszt-azonosito')
                && $keres->hasHeader('x-api-key', 'teszt-kulcs');
        });
    }

    public function test_egy_nevhez_mindharom_reszlet_lekerodik(): void
    {
        Http::fake([
            'https://magyarnevek.hu/api/v1/names/*' => Http::response([
                'name' => 'István',
                'sex' => 1,
                'description' => 'Magyar név leírása',
                'descriptionEnglish' => 'English description',
                'phonetic' => 'ist-ván',
                'certificate' => true,
                'group' => 1,
            ]),
            'https://magyarnevek.hu/api/v1/namedays/*' => Http::response([
                'name' => 'István',
                'dates' => [['hu' => 'aug. 20.', 'en' => 'Aug 20', 'iso' => '08-20', 'main' => true]],
            ]),
            'https://magyarnevek.hu/api/v1/name-forms/*' => Http::response([
                'baseName' => 'István',
                'forms' => ['latin' => ['Stephanus'], 'cyrillic' => [], 'greek' => []],
            ]),
        ]);

        $this->get('/nevek/Istv%C3%A1n')
            ->assertOk()
            ->assertSee('Magyar név leírása')
            ->assertSee('aug. 20.')
            ->assertSee('Stephanus');

        Http::assertSentCount(3);
    }

    public function test_osszetett_kereses_szurovel_megy(): void
    {
        Http::fake([
            'https://magyarnevek.hu/api/v1/search*' => Http::response([
                'data' => [['name' => 'Anna', 'sex' => 2]],
                'nextPageToken' => null,
            ]),
        ]);

        $this->get('/kereses?nameStart=An&sex=2')
            ->assertOk()
            ->assertSee('Anna');

        Http::assertSent(function ($keres) {
            return str_contains($keres->url(), '/api/v1/search')
                && str_contains($keres->url(), 'nameStart=An')
                && str_contains($keres->url(), 'sex=2');
        });
    }

    public function test_statisztika_megjelenik(): void
    {
        Http::fake([
            'https://magyarnevek.hu/api/v1/stats*' => Http::response([
                'data' => [['name' => 'Anna', 'year' => '2023', 'first' => 312, 'middle' => 88, 'sex' => 2]],
            ]),
        ]);

        $this->get('/statisztika?name=Anna&year=2023')
            ->assertOk()
            ->assertSee('312')
            ->assertSee('Anna');
    }

    public function test_tokenes_lapozas(): void
    {
        Http::fakeSequence()
            ->push(['data' => [['name' => 'Anna']], 'nextPageToken' => 'TESZT_TOKEN'])
            ->push(['data' => [['name' => 'Béla']], 'nextPageToken' => null]);

        $this->get('/nevek?limit=5')->assertOk()->assertSee('Anna');
        $this->get('/nevek?limit=5&page=2')->assertOk()->assertSee('Béla');

        Http::assertSent(function ($keres) {
            return str_contains($keres->url(), '/api/v1/names')
                && str_contains($keres->url(), 'pageToken=TESZT_TOKEN');
        });
    }
}
