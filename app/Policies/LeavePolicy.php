<?php

namespace App\Policies;

use App\LeaveStatus;
use App\Models\Leave;
use App\Models\User;
use App\RoleLevel;

class LeavePolicy
{
    public function viewAny(User $user): bool
    {
        return in_array(
            $user->role_id,
            [RoleLevel::Manager, RoleLevel::DepartmentManager, RoleLevel::OfficeManager],
            true
        );
    }

    public function view(User $user, Leave $leave): bool
    {
        return $leave->requester()->is($user)
            || $leave->supervisor_id === $user->id
            || $this->hasDepartmentAuthority($user, $leave);
    }

    public function create(User $user): bool
    {
        return $user->hasRoleLevel(RoleLevel::Employee);
    }

    public function forward(User $user, Leave $leave): bool
    {
        return $user->role_id === RoleLevel::Manager
            && $leave->supervisor_id === $user->id
            && $leave->status === LeaveStatus::Created;
    }

    public function approve(User $user, Leave $leave): bool
    {
        return $leave->isAtDepartmentStep()
            && $this->hasDepartmentAuthority($user, $leave);
    }

    public function deny(User $user, Leave $leave): bool
    {
        return $this->forward($user, $leave) || $this->approve($user, $leave);
    }

    private function hasDepartmentAuthority(User $user, Leave $leave): bool
    {
        return match ($user->role_id) {
            RoleLevel::DepartmentManager => $user->department_id === $leave->department_id,
            RoleLevel::OfficeManager => $leave->department->needsCover(),
            default => false,
        };
    }
}
