<?php

namespace App\Http\Controllers;

use App\Http\Requests\LeaveTypeCreateRequest;
use App\Http\Requests\LeaveTypeUpdateRequest;
use App\Models\LeaveType;
use App\RoleLevel;

class LeaveTypeController extends Controller
{
    public function index() {
        return response(status: 405);
    }

    public function store(LeaveTypeCreateRequest $request)
    {
        $user = auth()->user();

        if (! $user && $user->role_id !== RoleLevel::Administrator) {
            return response(status: 403);
        }

        $data = $request->validated();

        LeaveType::create($data);

        return redirect()->route('system-data');
    }

    public function update(LeaveTypeUpdateRequest $request, LeaveType $leaveType)
    {
        $user = auth()->user();

        if (! $user && $user->role_id !== RoleLevel::Administrator) {
            return response(status: 403);
        }

        $data = $request->validated();

        $updated = $leaveType->update($data);

        return redirect()->route('system-data');
    }

    public function destroy(LeaveType $leaveType)
    {

    }
}
