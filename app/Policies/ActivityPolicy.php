<?php

namespace App\Policies;

use App\Models\User;
use App\RoleLevel;

class ActivityPolicy
{
    public function create(User $user): bool {
        return $user->role_id === RoleLevel::Administrator;
    }

    public function update(User $user): bool {
        return $user->role_id === RoleLevel::Administrator;
    }

    public function delete(User $user): bool {
        return $user->role_id === RoleLevel::Administrator;
    }
}
