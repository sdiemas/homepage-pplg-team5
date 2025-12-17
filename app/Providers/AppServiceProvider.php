<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Beranda;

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
        // SEMUA VIEW dapat $berandaSettings
        View::composer('*', function ($view) {
            // ambil beranda yang is_active = 1, kalau gak ada ambil first()
            $berandaSettings = Beranda::where('is_active', true)->first() ?? Beranda::first();

            $view->with('berandaSettings', $berandaSettings);
        });
    }
}
