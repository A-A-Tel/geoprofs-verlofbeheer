<?php

namespace App\Http\Controllers;

use App\Http\Requests\LeaveCreateRequest;
use App\LeaveStatus;
use App\Models\Leave;
use App\Models\LeaveType;
use App\RoleLevel;

class LeaveController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->role->id === RoleLevel::Manager) {
            $leaves = $this->getManagerLeaves($user->id);
        }
        else if ($user->role->id === RoleLevel::DepartmentManager) {
            $leaves = $this->getDepartmentManagerLeaves($user->id);
        }
        else {
            return redirect()->route('dashboard');
        }

        return inertia('leave/index', ['leaves' => $leaves]);
    }

    public function show(string $id) {}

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
            return redirect()->route('leave.create', ['status' => 'failed']);
        }

        $leave->save();

        return redirect()->route('leave.create', ['status' => 'success']);
    }

    public function edit(string $id) {}

    public function update(string $id) {}

    public function destroy(string $id) {}

    private function getManagerLeaves(int $manager_id)
    {
        return Leave::where(
            [
                'supervisor_id' => $manager_id,
                'status' => LeaveStatus::created
            ]
        )
            ->with(['requester.data', 'type'])
            ->get();
    }

    private function getDepartmentManagerLeaves(int $department_id)
    {
        return Leave::where([
            'department_id' => $department_id,
            'status' => LeaveStatus::forwarded
        ])
            ->with(['requester.data', 'type'])
            ->get();
    }
}
