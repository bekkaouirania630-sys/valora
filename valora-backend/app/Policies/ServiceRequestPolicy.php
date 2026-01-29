<?php

namespace App\Policies;

use App\Models\DemandeService;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ServiceRequestPolicy
{
    use HandlesAuthorization;

    public function view(User $user, DemandeService $request)
    {
        return ($user->prestataire && $user->prestataire->id === $request->offreService->prestataire_id)
            || ($user->client && $user->client->id === $request->client_id)
            || $user->role === 'admin';
    }

    public function update(User $user, DemandeService $request)
    {
        return ($user->prestataire && $user->prestataire->id === $request->offreService->prestataire_id) 
            || $user->role === 'admin';
    }

    public function delete(User $user, DemandeService $request)
    {
        return ($user->client && $user->client->id === $request->client_id) 
            || $user->role === 'admin';
    }

    public function accept(User $user, DemandeService $request)
    {
        return $user->prestataire && $user->prestataire->id === $request->offreService->prestataire_id;
    }

    public function refuse(User $user, DemandeService $request)
    {
        return $user->prestataire && $user->prestataire->id === $request->offreService->prestataire_id;
    }
}
