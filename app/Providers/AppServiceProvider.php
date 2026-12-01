<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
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
        /*
        |--------------------------------------------------------------------------
        | Rate limit para login
        |--------------------------------------------------------------------------
        */

        RateLimiter::for('login', function (Request $request) {
            return Limit::perMinute(5)->by(
                strtolower((string) $request->input('email')) . '|' . $request->ip()
            );
        });

        /*
        |--------------------------------------------------------------------------
        | Rate limit para verificación 2FA
        |--------------------------------------------------------------------------
        */

        RateLimiter::for('2fa-actions', function (Request $request) {
            return Limit::perMinute(5)->by(
                ($request->user()?->id ?? 'guest') . '|' . $request->ip()
            );
        });

        /*
        |--------------------------------------------------------------------------
        | Rate limit para verificación 2FA API
        |--------------------------------------------------------------------------
        */

        RateLimiter::for('2fa', function (Request $request) {
            return Limit::perMinute(5)
                ->by($request->ip());
        });
    }
}