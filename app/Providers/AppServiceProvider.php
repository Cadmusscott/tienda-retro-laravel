<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL; // <-- Importante

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Solo forzar HTTPS si NO estamos en local
        if (config('app.env') === 'production' && config('app.url') !== 'http://localhost') {
            URL::forceScheme('https');
        }
    }
}
