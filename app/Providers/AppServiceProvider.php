<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Http::macro('api', function () {

            $clientId = config('services.api.client_id');
            $apiKey = config('services.api.api_key');

            if (empty($clientId) || empty($apiKey)) {throw new RuntimeException(
                    'Hiányzik az API azonosító vagy kulcs.'
                );
            }

            $fejlecek = [
                'Accept' => 'application/json',
                'x-client-id' => $clientId,
                'x-api-key' => $apiKey,
            ];

            if (config('services.api.origin')) {
                $fejlecek['Origin'] = config('services.api.origin');
            }

            return Http::withHeaders($fejlecek)->baseUrl(config('services.api.base_uri'))->timeout(15);
        });
    }
}
