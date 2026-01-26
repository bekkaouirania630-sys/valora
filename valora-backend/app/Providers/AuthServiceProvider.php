<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

// Import des modèles
use App\Models\ServiceOffer;
use App\Models\ServiceRequest;
use App\Models\Review;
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
        ServiceOffer::class => ServiceOfferPolicy::class,
        ServiceRequest::class => ServiceRequestPolicy::class,
        Review::class => ReviewPolicy::class,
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
