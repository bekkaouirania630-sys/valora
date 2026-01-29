<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

// Import des modèles
use App\Models\OffreService;
use App\Models\DemandeService;
use App\Models\Evaluation;
use App\Models\User;

// Import des policies
use App\Policies\ServiceOfferPolicy;
use App\Policies\ServiceRequestPolicy;
use App\Policies\ReviewPolicy;
use App\Policies\UserPolicy;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        OffreService::class => ServiceOfferPolicy::class,
        DemandeService::class => ServiceRequestPolicy::class,
        Evaluation::class => ReviewPolicy::class,
        User::class => UserPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();
    }
}
