<?php

namespace App\Http\Controllers;

use App\Action;
use App\Events\LeaveAction;
use App\Http\Requests\LeaveCreateRequest;
use App\LeaveNotificationType;
use App\LeaveStatus;
use App\Models\Department;
use App\Models\Leave;
use App\Models\LeaveType;
use App\Models\User;
use App\RoleLevel;
use App\StaticDepartments;
use App\Status;

class LeaveController extends Controller
{
    public function index()
    {
        /** @var User $user */
        $user = auth()->user();

        if ($user->role->id === RoleLevel::Manager) {
            $leaves = $this->getManagerLeaves($user->id);
        } elseif ($user->role->id === RoleLevel::DepartmentManager) {
            $leaves = $this->getDepartmentManagerLeaves($user->department_id);
        } elseif ($user->role->id === RoleLevel::OfficeManager) {
            $leaves = $this->getOfficeManagerLeaves();
        } else {
            return redirect()->route('dashboard');
        }

        return inertia('leave/index', ['leaves' => $leaves]);
    }

    public function show(Leave $leave)
    {
        return inertia('leave/show', ['leave' => $leave->load(['type', 'requester.data'])]);
    }

    public function create()
    {
        $user = auth()->user();

        if ($user == null || ! $user->hasRoleLevel(RoleLevel::Employee)) {
            return redirect()->back();
        }

        return inertia('leave/create', ['types' => LeaveType::all(), 'available_days' => $user->getRemainingLeaveDays()]);
    }

    public function store(LeaveCreateRequest $request)
    {
        $data = $request->validated();
        $user = auth()->user();

        $leave = new Leave($data);

        $leave->department()->associate($user->department);
        $leave->supervisor()->associate($user->supervisor);
        $leave->requester()->associate($user);
        $leave->type()->associate($data['type']);

        if ($leave->type->name === 'Verlof' && $leave->getAmountOfDays() > $user->getRemainingLeaveDays()) {
            return operation_redirect(
                'leaves.create',
                Status::Failed,
                Action::Store
            );
        }


        switch ($user->role_id) {
            case RoleLevel::Employee:
                $leave->save();
                $isUnavailable = $this->broadcastCreatedLeave($leave);
                if ($isUnavailable) {
                    $leave->status = LeaveStatus::Forwarded;
                    $leave->save();
                }
                break;
            case RoleLevel::Manager:
                $leave->status = LeaveStatus::Forwarded;
                $leave->save();
                $this->broadcastForwardedLeave($leave);
                break;
            case RoleLevel::DepartmentManager:
                $leave->status = LeaveStatus::Approved;
                $leave->save();
                break;
            default:
                break;
        }

        return operation_redirect(
            'leaves.create',
            Status::Success,
            Action::Store
        );
    }

    public function edit(Leave $id)
    {
        return redirect()->back();
    }

    public function update(Leave $id)
    {
        return redirect()->back();
    }

    public function destroy(Leave $id)
    {
        return redirect()->back();
    }

    public function forward(Leave $leave)
    {
        /** @var User $user */
        $user = auth()->user();

        if (
            $user->role_id !== RoleLevel::Manager ||
            $leave->supervisor_id !== $user->id ||
            $leave->status !== LeaveStatus::Created
        ) {
            return redirect()->route('dashboard');
        }

        $leave->status = LeaveStatus::Forwarded;
        $leave->save();

        broadcast(new LeaveAction($leave->department->getManager()->id, $leave->id, LeaveNotificationType::Forwarded));

        return operation_redirect(
            'leaves.index',
            Status::Success,
            Action::Store
        );
    }

    public function approve(Leave $leave)
    {
        /** @var User $user */
        $user = auth()->user();

        if (
            $user->role_id !== RoleLevel::DepartmentManager ||
            $leave->department_id !== $user->department_id ||
            $leave->status !== LeaveStatus::Forwarded
        ) {
            return redirect()->route('dashboard');
        }

        $leave->status = LeaveStatus::Approved;
        $leave->save();

        return operation_redirect(
            'leaves.index',
            Status::Success,
            Action::Update
        );
    }

    public function deny(Leave $leave)
    {
        /** @var User $user */
        $user = auth()->user();

        $isManager = $user->role_id !== RoleLevel::Manager ||
            $leave->supervisor_id !== $user->id ||
            $leave->status !== LeaveStatus::Created;

        $isDepartmentManager = $user->role_id !== RoleLevel::DepartmentManager ||
            $leave->department_id !== $user->department_id ||
            $leave->status !== LeaveStatus::Forwarded;

        if ($isManager === $isDepartmentManager) {
            return redirect()->route('dashboard');
        }

        $leave->status = LeaveStatus::Denied;
        $leave->save();

        return operation_redirect(
            'leaves.index',
            Status::Success,
            Action::Destroy
        );
    }

    private function getManagerLeaves(int $manager_id)
    {
        return Leave::where(
            [
                'supervisor_id' => $manager_id,
                'status' => LeaveStatus::Created,
            ]
        )
            ->with(['requester.data', 'type'])
            ->get();
    }

    private function getDepartmentManagerLeaves(int $department_id)
    {
        return Leave::where([
            'department_id' => $department_id,
            'status' => LeaveStatus::Forwarded,
        ])
            ->with(['requester.data', 'type'])
            ->get();
    }

    /**
     * Broadcasts it to the right person.
     *
     * @param Leave $leave
     * @return bool When the manager is not available.
     */
    private function broadcastCreatedLeave(Leave $leave): bool
    {

        if ($leave->supervisor->isOffToday()){
            $this->broadcastForwardedLeave($leave);
            return true;
        }

        broadcast(new LeaveAction($leave->supervisor_id, $leave->id, LeaveNotificationType::Created));
        return false;
    }

    private function broadcastForwardedLeave(Leave $leave)
    {
        $departmentManager = $leave->department->getManager();
        if ($departmentManager->isOffToday()){
            $officeManagers = User::where('role_id', RoleLevel::OfficeManager)->get();
            foreach ($officeManagers as $officeManager) {
                broadcast(new LeaveAction($officeManager->id, $leave->id, LeaveNotificationType::Forwarded));
            }
        } else {
            broadcast(new LeaveAction($departmentManager->id, $leave->id, LeaveNotificationType::Forwarded));
        }
    }

    private function getOfficeManagerLeaves()
    {
        $departmentIds = Department::all()
            ->whereNotIn('id', [StaticDepartments::Ict, StaticDepartments::Office])
            ->filter(function ($department) {
                $manager = $department->getManager();

                return $manager !== null && $manager->isOffToday();
            })
            ->pluck('id');

        return Leave::where('status', LeaveStatus::Forwarded)
            ->whereIn('department_id', $departmentIds);
    }
}
