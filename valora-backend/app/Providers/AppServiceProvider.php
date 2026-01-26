<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

// Models
use App\Models\DemandeService;

// Observers
use App\Observers\DemandeServiceObserver;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Ici tu peux enregistrer d'autres services si nécessaire
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Observer pour DemandeService
        DemandeService::observe(DemandeServiceObserver::class);
    }
}
