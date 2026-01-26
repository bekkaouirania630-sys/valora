<?php

namespace App\Policies;

use App\Models\Review;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ReviewPolicy
{
    use HandlesAuthorization;

    public function create(User $user)
    {
        return $user->role === 'client'; // Seuls les clients évaluent
    }

    public function update(User $user, Review $review)
    {
        return $user->id === $review->client_id || $user->role === 'admin';
    }

    public function delete(User $user, Review $review)
    {
        return $user->id === $review->client_id || $user->role === 'admin';
    }
}
