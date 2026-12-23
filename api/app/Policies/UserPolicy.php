<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class UserPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the actor can view the full user collection.
     */
    public function viewAny(?User $actor): bool
    {
        return $actor !== null && $actor->is_admin;
    }

    /**
     * Determine whether the actor can view the given user.
     */
    public function view(?User $actor, User $user): bool
    {
        if (! $actor) {
            return false;
        }

        return $actor->is_admin || $actor->id === $user->id;
    }

    /**
     * Determine whether the actor can update the given user.
     */
    public function update(User $actor, User $user): bool
    {
        // allow if admin or updating own profile
        return $actor->is_admin || $actor->id === $user->id;
    }

    /**
     * Determine whether the actor can assign admin status to a user.
     */
    public function assignAdmin(User $actor, User $user): bool
    {
        return $actor->is_admin;
    }
}
