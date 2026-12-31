<?php

namespace App\Http\Controllers;

use App\Http\Requests\LeaveTypeCreateRequest;
use App\Http\Requests\LeaveTypeUpdateRequest;
use App\Models\LeaveType;

class LeaveTypeController extends Controller
{
    public function store(LeaveTypeCreateRequest $request)
    {
        $data = $request->validated();

        LeaveType::create($data);

        return redirect()->route('system-data');
    }

    public function update(LeaveTypeUpdateRequest $request, LeaveType $leaveType)
    {
        $data = $request->validated();

        $leaveType->update($data);

        return redirect()->route('system-data');
    }

    public function destroy(LeaveType $leaveType)
    {
        $leaveType->delete();

        return redirect()->route('system-data');
    }
}
