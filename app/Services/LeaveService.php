<?php

namespace App\Services;

use App\Events\LeaveAction;
use App\LeaveNotificationType;
use App\LeaveStatus;
use App\LeaveWindow;
use App\Models\Department;
use App\Models\Leave;
use App\Models\User;
use App\RoleLevel;
use App\StaticDepartments;
use Illuminate\Support\Collection;

/**
 * Approval chain: supervisor (manager) -> department manager -> office manager.
 *
 * The status only records what a person has actually done:
 *   Created   = nobody has acted yet
 *   Forwarded = the manager step is done
 *
 * Who may stand in for whom is never stored. It is worked out from who is
 * off duty at the moment of asking.
 */
class LeaveService
{
    /**
     * @return bool False when the leave could not be submitted.
     */
    public function create(User $user, array $data): bool
    {
        $status = match ($user->role_id) {
            RoleLevel::Employee => LeaveStatus::Created,
            RoleLevel::Manager => LeaveStatus::Forwarded,
            RoleLevel::DepartmentManager => LeaveStatus::Approved,
            default => null,
        };

        if ($status === null) {
            return false;
        }

        $leave = new Leave($data);

        $leave->department()->associate($user->department);
        $leave->supervisor()->associate($user->supervisor);
        $leave->requester()->associate($user);
        $leave->type()->associate($data['type_id']);

        if ($leave->type->uses_leave_days && $leave->getAmountOfDays() > $user->getRemainingLeaveDays()) {
            return false;
        }

        if ($leave->type->window === LeaveWindow::CurrentDay) {
            $leave->start_on = now();
        }

        $leave->status = $status;
        $leave->save();

        if ($status !== LeaveStatus::Approved) {
            $this->notifyNextApprover($leave);
        }

        return true;
    }

    /**
     * The leaves this user can act on right now.
     */
    public function pendingFor(User $user): Collection
    {
        $query = Leave::with([
            'requester.data',
            'type' => fn ($query) => $query->withTrashed(),
        ]);

        if ($user->role_id === RoleLevel::Manager) {
            return $query
                ->where('supervisor_id', $user->id)
                ->where('status', LeaveStatus::Created)
                ->get();
        }

        $departmentIds = $user->role_id === RoleLevel::OfficeManager
            ? $this->departmentIdsNeedingCover()
            : array_filter([$user->department_id]);

        if (empty($departmentIds)) {
            return collect();
        }

        return $query
            ->with(['supervisor', 'department'])
            ->whereIn('department_id', $departmentIds)
            ->whereIn('status', [LeaveStatus::Created, LeaveStatus::Forwarded])
            ->get()
            ->filter(fn (Leave $leave) => $user->can('approve', $leave))
            ->each(fn (Leave $leave) => $leave->unsetRelation('supervisor')->unsetRelation('department'))
            ->values();
    }

    public function forward(Leave $leave): void
    {
        $leave->status = LeaveStatus::Forwarded;
        $leave->save();

        $this->notifyNextApprover($leave);
    }

    public function approve(Leave $leave): void
    {
        $leave->status = LeaveStatus::Approved;
        $leave->save();
    }

    public function deny(Leave $leave): void
    {
        $leave->status = LeaveStatus::Denied;
        $leave->save();
    }

    private function departmentIdsNeedingCover(): array
    {
        return Department::all()
            ->filter(fn (Department $department) => $department->needsCover())
            ->pluck('id')
            ->all();
    }

    private function notifyNextApprover(Leave $leave): void
    {
        if (! $leave->isAtDepartmentStep()) {
            broadcast(new LeaveAction($leave->supervisor_id, $leave->id, LeaveNotificationType::Created));
            return;
        }

        $department = $leave->department;

        if ($department->needsCover()) {
            $recipients = User::where('role_id', RoleLevel::OfficeManager)->get();
        } else {
            $recipients = collect([$department->getManager()])->filter();
        }

        foreach ($recipients as $recipient) {
            broadcast(new LeaveAction($recipient->id, $leave->id, LeaveNotificationType::Forwarded));
        }
    }
}
