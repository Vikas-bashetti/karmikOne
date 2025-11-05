<?php

namespace App\Policies;

use App\Models\Entity;
use App\Models\User;

class EntityPolicy
{
    /**
     * Determine whether the user can create models.
     * We'll allow any authenticated 'admin' to try.
     * The controller will handle the parent/child logic.
     */
    public function create(User $user): bool
    {
        return $user->role === 'admin';
    }

    // ... you can add view, update, delete policies here
}