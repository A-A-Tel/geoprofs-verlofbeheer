<?php

namespace App\Http\Controllers;

use App\Http\Requests\LeaveCreateRequest;
use App\LeaveStatus;
use App\Models\Leave;
use App\Models\LeaveType;
use App\RoleLevel;
use Illuminate\Support\Facades\Log;

class LeaveController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->role->id === RoleLevel::Manager) {
            $leaves = $this->getManagerLeaves($user->id);
        } elseif ($user->role->id === RoleLevel::DepartmentManager) {
            $leaves = $this->getDepartmentManagerLeaves($user->id);
        } else {
            return redirect()->route('dashboard');
        }

        return inertia('leave/index', ['leaves' => $leaves]);
    }

    public function show(Leave $leave) {

        Log::debug($leave->id);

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
        $leave->manager()->associate($user->department->getManager());
        $leave->type()->associate($data['type']);

        if ($leave->type->name === 'Verlof' && $leave->getAmountOfDays() > $user->getRemainingLeaveDays()) {
            return redirect()->route('leaves.create', ['status' => 'failed']);
        }

        $leave->save();

        return redirect()->route('leaves.create', ['status' => 'success']);
    }

    public function edit(string $id) {}

    public function update(string $id) {}

    public function destroy(string $id) {}

    public function forward(Leave $leave)
    {
        $user = auth()->user();

        if (
            $user->role_id !== RoleLevel::Manager->value ||
            $leave->supervisor_id !== $user->id ||
            $leave->status !== LeaveStatus::Created
        ) {
            return redirect()->route('dashboard');
        }

        $leave->status = LeaveStatus::Forwarded;
        $leave->save();

        return redirect()->route('leaves.index', ['status' => 'success']);
    }

    public function approve(Leave $leave)
    {
        $user = auth()->user();

        if (
            $user->role_id !== RoleLevel::DepartmentManager->value ||
            $leave->department_id !== $user->department_id ||
            $leave->status !== LeaveStatus::Forwarded
        ) {
            return redirect()->route('dashboard');
        }

        $leave->status = LeaveStatus::Approved;
        $leave->save();

        return redirect()->route('leaves.index', ['status' => 'success']);
    }

    public function deny(Leave $leave)
    {
        $user = auth()->user();

        $isManager = $user->role_id === RoleLevel::Manager->value
            && $leave->supervisor_id === $user->id
            && $leave->status === LeaveStatus::Created;

        $isDepartmentManager = $user->role_id === RoleLevel::DepartmentManager->value
            && $leave->department_id === $user->department_id
            && $leave->status === LeaveStatus::Forwarded;

        if (! $isManager && ! $isDepartmentManager) {
            return redirect()->route('dashboard');
        }

        $leave->status = LeaveStatus::Denied;
        $leave->save();

        return redirect()->route('leaves.index', ['status' => 'success']);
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
}
