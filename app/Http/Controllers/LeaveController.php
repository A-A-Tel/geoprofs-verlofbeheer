<?php

namespace App\Http\Controllers;

use App\Action;
use App\Http\Requests\LeaveCreateRequest;
use App\Models\Leave;
use App\Models\LeaveType;
use App\Models\User;
use App\RoleLevel;
use App\Services\LeaveService;
use App\Status;

class LeaveController extends Controller
{
    public function __construct(private readonly LeaveService $leaveService)
    {
    }

    public function index()
    {
        /** @var User $user */
        $user = auth()->user();

        $approverRoles = [RoleLevel::Manager, RoleLevel::DepartmentManager, RoleLevel::OfficeManager];

        if (! in_array($user->role_id, $approverRoles, true)) {
            return redirect()->route('dashboard');
        }

        return inertia('leave/index', ['leaves' => $this->leaveService->pendingFor($user)]);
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
        $created = $this->leaveService->create(auth()->user(), $request->validated());

        return operation_redirect(
            'leaves.create',
            $created ? Status::Success : Status::Failed,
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
        if (! $this->leaveService->canForward(auth()->user(), $leave)) {
            return redirect()->route('dashboard');
        }

        $this->leaveService->forward($leave);

        return operation_redirect('leaves.index', Status::Success, Action::Store);
    }

    public function approve(Leave $leave)
    {
        if (! $this->leaveService->canApprove(auth()->user(), $leave)) {
            return redirect()->route('dashboard');
        }

        $this->leaveService->approve($leave);

        return operation_redirect('leaves.index', Status::Success, Action::Update);
    }

    public function deny(Leave $leave)
    {
        if (! $this->leaveService->canDeny(auth()->user(), $leave)) {
            return redirect()->route('dashboard');
        }

        $this->leaveService->deny($leave);

        return operation_redirect('leaves.index', Status::Success, Action::Destroy);
    }
}
