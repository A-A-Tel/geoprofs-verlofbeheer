<?php

use App\RoleLevel;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('notifications/{manager}', function ($id) {
    $user = auth()->user();

    if ($user == null || $id !== $user->id) return false;

    if ($user->role_id === RoleLevel::OfficeManager) {
        // TODO: We moeten de officemanager apart toegang geven op basis van of er een afdelingsleider afwezig is.
        // TODO: Dit bewaren we voor een ander kaartje.
        return false;
    }

    return $user->role_id === RoleLevel::Manager || $user->role_id === RoleLevel::DepartmentManager;
});
