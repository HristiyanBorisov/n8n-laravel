<?php

namespace App\Providers;

use App\Services\N8nService;
use GuzzleHttp\Client;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(N8nService::class, function () {
            return new N8nService(
                new Client(
                    [
                        'base_uri' => env('N8N_BASE_URL'),
                        'timeout'  => 30,
                    ]
                )
            );
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
