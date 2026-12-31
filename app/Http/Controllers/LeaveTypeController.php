<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLeaveTypeRequest;
use App\Http\Requests\UpdateLeaveTypeRequest;
use App\Models\LeaveType;

class LeaveTypeController extends Controller
{
    public function store(StoreLeaveTypeRequest $request)
    {
        $data = $request->validated();

        LeaveType::create($data);

        return redirect()->route('system-data');
    }

    public function update(UpdateLeaveTypeRequest $request, LeaveType $leaveType)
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
