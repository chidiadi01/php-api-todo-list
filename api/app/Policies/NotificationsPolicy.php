<?php

namespace App\Policies;

use App\Models\Notifications;
use App\Models\User;

class NotificationsPolicy
{
    /**
     * Determine whether the user can view any notifications.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Only the owner of the notification can view it.
     */
    public function view(User $user, Notifications $notifications): bool
    {
        return $user->id === $notifications->user_id;
    }

    /**
     * Users can only mark their own notifications as read.
     */
    public function update(User $user, Notifications $notifications): bool
    {
        return $user->id === $notifications->user_id;
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function delete(User $user, Notifications $notifications): bool
    {
        return false;
    }

    public function restore(User $user, Notifications $notifications): bool
    {
        return false;
    }

    public function forceDelete(User $user, Notifications $notifications): bool
    {
        return false;
    }
}
