<?php

namespace App\Policies;

use App\Models\Department;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class DepartmentPolicy
{
    /**
     * Determine whether the user can view any models.
     * An admin can view all departments for their entity.
     */
    public function viewAny(User $user): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can view the model.
     * An admin can view a department if it belongs to their entity.
     */
    public function view(User $user, Department $department): bool
    {
        return $user->entity_id === $department->entity_id && $user->role === 'admin';
    }

    /**
     * Determine whether the user can create models.
     * An admin can create a department for their own entity.
     */
    public function create(User $user): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can update the model.
     * An admin can update a department if it belongs to their entity.
     */
    public function update(User $user, Department $department): bool
    {
        return $user->entity_id === $department->entity_id && $user->role === 'admin';
    }

    /**
     * Determine whether the user can delete the model.
     * An admin can delete a department if it belongs to their entity.
     */
    public function delete(User $user, Department $department): bool
    {
        return $user->entity_id === $department->entity_id && $user->role === 'admin';
    }
}