<?php

namespace App\Policies;

use App\Models\ServiceOffer;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ServiceOfferPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return true; // tout le monde connecté peut voir les offres
    }

    public function view(User $user, ServiceOffer $offer)
    {
        return true; // tout le monde connecté peut consulter une offre
    }

    public function create(User $user)
    {
        return $user->role === 'client'; // seuls les clients créent des offres
    }

    public function update(User $user, ServiceOffer $offer)
    {
        return $user->id === $offer->client_id || $user->role === 'admin';
    }

    public function delete(User $user, ServiceOffer $offer)
    {
        return $user->id === $offer->client_id || $user->role === 'admin';
    }
}
