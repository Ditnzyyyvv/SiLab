<?php

namespace App\Providers;

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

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
        // Kompatibilitas panjang index string untuk MySQL/MariaDB di shared hosting (InfinityFree)
        Schema::defaultStringLength(191);

        // Paksa skema HTTPS ketika APP_URL menggunakan https:// (misal di InfinityFree / Cloudflare)
        if (str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }
    }
}
