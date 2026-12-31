<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\LeaveType;

class SystemDataController extends Controller
{
    public function index()
    {
        $departments = Department::all();
        $leaveTypes = LeaveType::all();

        return inertia('system-data/index', [
            'departments' => $departments,
            'leave_types' => $leaveTypes,
        ]);
    }
}
