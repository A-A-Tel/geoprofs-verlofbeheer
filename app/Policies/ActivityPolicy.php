<?php

namespace App\Policies;

use App\Models\User;
use App\RoleLevel;

class ActivityPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role_id === RoleLevel::Administrator;
    }
}
