<?php

namespace App\Policies;

use App\Models\Bid;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class BidPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->role === 'user';
    }

    public function view(User $user, Bid $bid): bool
    {
        return $user->id === $bid->user_id || $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->role === 'user';
    }

    public function update(User $user, Bid $bid): bool
    {
        return $user->id === $bid->user_id || $user->isAdmin();
    }

    public function delete(User $user, Bid $bid): bool
    {
        return $user->id === $bid->user_id || $user->isAdmin();
    }

    public function restore(User $user, Bid $bid): bool
    {
        return $user->isAdmin();
    }

    public function forceDelete(User $user, Bid $bid): bool
    {
        return $user->isAdmin();
    }

    public function withdraw(User $user, Bid $bid): bool
    {
        return $user->id === $bid->user_id && $bid->status === 'active';
    }
}
