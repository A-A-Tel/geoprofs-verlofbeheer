<?php

namespace Tests\Concerns;

use App\LeaveStatus;
use App\Models\Leave;
use App\Models\LeaveType;
use App\Models\User;

trait MakesUsersOffDuty
{
    /** Gives the user an approved leave that covers today. */
    private function makeOffDuty(User $user): void
    {
        Leave::forceCreate([
            'department_id' => $user->department_id,
            'requester_id' => $user->id,
            'supervisor_id' => $user->supervisor_id ?? $user->id,
            'type_id' => LeaveType::firstOrFail()->id,
            'reason' => 'Off duty',
            'start_on' => today(),
            'end_on' => today(),
            'status' => LeaveStatus::Approved,
        ]);
    }
}
