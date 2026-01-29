<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

// Models

// Observers
use App\Observers\DemandeServiceObserver;

use Illuminate\Support\Facades\Gate;
use App\Models\DemandeService;
use App\Policies\ServiceRequestPolicy;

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

        // Map policies
        Gate::policy(DemandeService::class, ServiceRequestPolicy::class);
    }
}
