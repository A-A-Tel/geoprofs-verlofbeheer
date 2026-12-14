<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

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

    Route::resource('leaves', LeaveController::class)->parameters(['leaves' => 'leave']);
    Route::prefix('leaves')->group(function () {
        Route::patch('/{leave}/forward', [LeaveController::class, 'forward'])->name('leaves.forward');
        Route::patch('/{leave}/approve', [LeaveController::class, 'approve'])->name('leaves.approve');
        Route::patch('/{leave}/deny', [LeaveController::class, 'deny'])->name('leaves.deny');
    });

    Route::resource('users', UserController::class)->parameters(['users' => 'user']);
    Route::resource('activities', ActivityController::class)->parameters(['activities' => 'user']);
});
