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
        // Register Event Listeners
        \Illuminate\Support\Facades\Event::listen(
            \App\Events\PendaftaranDisetujui::class,
            \App\Listeners\NotifikasiStatusPendaftaran::class
        );
        
        // Load helper functions
        if (file_exists($helperPath = app_path('Helpers/ViteHelper.php'))) {
            require_once $helperPath;
        }
    }
}
