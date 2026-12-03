<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        RateLimiter::for('contacto', fn (Request $request) => Limit::perMinute(5)->by($request->ip()));
        RateLimiter::for('suscripcion', fn (Request $request) => Limit::perMinute(5)->by($request->ip()));

        // Forzar HTTPS en producción y cualquier entorno no-local (Cloudflare, Nginx proxy)
        if (!$this->app->isLocal()) {
            URL::forceScheme('https');
        }
    }
}
