<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
// On ajoute cette ligne pour pouvoir utiliser l'outil de gestion des URL
use Illuminate\Support\Facades\URL;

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
        // Force le passage en HTTPS si l'application est en production sur Railway
        if (config('app.env') === 'production') {
            URL::forceScheme('https');
        }
    }
}