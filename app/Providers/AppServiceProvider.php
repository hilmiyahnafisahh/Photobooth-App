<?php

namespace App\Providers;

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
        // Halaman QR: banyak HP pengunjung berbagi 1 IP WiFi kampus, jadi batasi per sesi+IP, bukan per IP saja.
        \Illuminate\Support\Facades\RateLimiter::for('qr', function (\Illuminate\Http\Request $request) {
            $session = $request->route('session');
            $key = is_object($session) ? $session->getKey() : (string) $session;

            return \Illuminate\Cache\RateLimiting\Limit::perMinute(300)->by($key.'|'.$request->ip());
        });
    }
}
