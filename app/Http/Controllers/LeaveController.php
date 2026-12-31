<?php

namespace App\Http\Controllers;

use App\Action;
use App\Http\Requests\LeaveCreateRequest;
use App\Models\Leave;
use App\Models\LeaveType;
use App\Services\LeaveService;
use App\Status;

class LeaveController extends Controller
{
    public function __construct(private readonly LeaveService $leaveService) {}

    public function index()
    {
        return inertia('leave/index', ['leaves' => $this->leaveService->pendingFor(auth()->user())]);
    }

    public function show(Leave $leave)
    {
        // Don't send relations loaded by the policy to the frontend.
        $leave->unsetRelation('supervisor')->unsetRelation('department');

        return inertia('leave/show', ['leave' => $leave->load(['type', 'requester.data'])]);
    }

    public function create()
    {
        return inertia('leave/create', [
            'types' => LeaveType::all(),
            'available_days' => auth()->user()->getRemainingLeaveDays(),
        ]);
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

    public function forward(Leave $leave)
    {
        $this->leaveService->forward($leave);

        return operation_redirect('leaves.index', Status::Success, Action::Store);
    }

    public function approve(Leave $leave)
    {
        $this->leaveService->approve($leave);

        return operation_redirect('leaves.index', Status::Success, Action::Update);
    }

    public function deny(Leave $leave)
    {
        $this->leaveService->deny($leave);

        return operation_redirect('leaves.index', Status::Success, Action::Destroy);
    }
}
