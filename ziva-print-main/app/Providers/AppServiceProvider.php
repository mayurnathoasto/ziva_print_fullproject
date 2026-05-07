<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use Illuminate\Support\Facades\Schema;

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
        // Dynamically tell PHP cURL to use the downloaded authoritative SSL certificates.
        // This solves the Cloudinary verify issue securely without requiring a restart.
        if (file_exists('C:\wamp64\bin\php\php8.2.0\cacert.pem')) {
            putenv('CURL_CA_BUNDLE=C:\wamp64\bin\php\php8.2.0\cacert.pem');
        }

        Schema::defaultStringLength(191);

    }
}
