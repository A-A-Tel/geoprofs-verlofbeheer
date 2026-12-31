<?php

namespace App\Policies;

use App\Models\LeaveType;
use App\Models\User;
use App\RoleLevel;

class LeaveTypePolicy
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
    public function update(User $user, LeaveType $leaveType): bool
    {
        return $user->role_id === RoleLevel::Administrator;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, LeaveType $leaveType): bool
    {
        return $user->role_id === RoleLevel::Administrator;
    }
}
