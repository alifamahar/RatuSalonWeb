<?php

namespace App\Providers;

use Carbon\Carbon;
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
        // Nama hari & bulan dalam Bahasa Indonesia (untuk translatedFormat)
        Carbon::setLocale('id');

        RateLimiter::for('tryon', fn (Request $request) => Limit::perMinute(5)
            ->by($request->user()?->id ?: $request->ip())
            ->response(fn () => back()->with('tryon_error', 'Batas percobaan tercapai (5 kali per menit). Tunggu sebentar lalu coba lagi.')));
    }
}
