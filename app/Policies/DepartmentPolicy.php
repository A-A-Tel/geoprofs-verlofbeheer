<?php

namespace App\Policies;

use App\Models\Department;
use App\Models\User;
use App\RoleLevel;
use Illuminate\Auth\Access\Response;

class DepartmentPolicy
{

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->role_id === RoleLevel::Administrator;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Department $department): bool
    {
        return $user->role_id === RoleLevel::Administrator;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Department $department): bool
    {
        return $user->role_id === RoleLevel::Administrator;
    }
}
