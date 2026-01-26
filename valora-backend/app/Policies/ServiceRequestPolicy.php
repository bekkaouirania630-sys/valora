<?php

namespace App\Policies;

use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ServiceRequestPolicy
{
    use HandlesAuthorization;

    public function view(User $user, ServiceRequest $request)
    {
        return $user->id === $request->provider_id
            || $user->id === $request->offer->client_id
            || $user->role === 'admin';
    }

    public function update(User $user, ServiceRequest $request)
    {
        // seulement le prestataire ou l'admin peut changer le status
        return $user->id === $request->provider_id || $user->role === 'admin';
    }

    public function delete(User $user, ServiceRequest $request)
    {
        return $user->id === $request->offer->client_id || $user->role === 'admin';
    }

    public function accept(User $user, ServiceRequest $request)
    {
        return $user->id === $request->provider_id;
    }

    public function refuse(User $user, ServiceRequest $request)
    {
        return $user->id === $request->provider_id;
    }
}
