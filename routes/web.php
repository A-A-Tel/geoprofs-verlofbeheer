<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\LeaveTypeController;
use App\Http\Controllers\SystemDataController;
use App\Http\Controllers\UserController;
use App\Models\Department;
use App\Models\Leave;
use App\Models\LeaveType;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Spatie\Activitylog\Models\Activity;

Route::get('/login', function () {
    return Inertia::render('login', []);
});

Route::controller(AuthController::class)->group(function () {
    Route::post('/login', 'login')->name('login');
    Route::post('/logout', 'logout')->name('logout');
});

Route::middleware('auth')->group(function () {

    Route::get('/', function () {
        return Inertia::render('dashboard', []);
    })->name('dashboard');

    Route::get('/test', function () {
        return Inertia::render('testpage', []);
    })->name('testpage');

    Route::resource('leaves', LeaveController::class)
        ->parameters(['leaves' => 'leave'])
        ->except(['edit', 'update', 'destroy'])
        ->middlewareFor('index', 'can:viewAny,' . Leave::class)
        ->middlewareFor(['create', 'store'], 'can:create,' . Leave::class)
        ->middlewareFor('show', 'can:view,leave');

    Route::controller(LeaveController::class)
        ->prefix('leaves')
        ->group(function () {
            Route::patch('/{leave}/forward', 'forward')
                ->name('leaves.forward')
                ->middleware('can:forward,leave');

            Route::patch('/{leave}/approve', 'approve')
                ->name('leaves.approve')
                ->middleware('can:approve,leave');

            Route::patch('/{leave}/deny', 'deny')
                ->name('leaves.deny')
                ->middleware('can:deny,leave');
        });

    Route::resource('users', UserController::class)
        ->parameters(['users' => 'user'])
        ->middlewareFor('index', 'can:viewAny,' . User::class)
        ->middlewareFor(['create', 'store'], 'can:create,' . User::class)
        ->middlewareFor('show', 'can:view,user')
        ->middlewareFor(['edit', 'update'], 'can:update,user')
        ->middlewareFor('destroy', 'can:delete,user');

    Route::apiResource('leaveTypes', LeaveTypeController::class)
        ->parameters(['leaveTypes' => 'leaveType'])
        ->except(['index', 'show'])
        ->middlewareFor('store', 'can:create,' . LeaveType::class)
        ->middlewareFor('update', 'can:update,leaveType')
        ->middlewareFor('destroy', 'can:delete,leaveType');

    Route::apiResource('departments', DepartmentController::class)
        ->parameters(['departments' => 'department'])
        ->except(['index', 'show'])
        ->middlewareFor('store', 'can:create,' . Department::class)
        ->middlewareFor('update', 'can:update,department')
        ->middlewareFor('destroy', 'can:delete,department');

    Route::get('activities', [ActivityController::class, 'index'])
        ->name('activities')
        ->middleware('can:viewAny,' . Activity::class);

    Route::get('system-data', [SystemDataController::class, 'index'])
        ->name('system-data')
        ->middleware('can:viewSystemData');
});
