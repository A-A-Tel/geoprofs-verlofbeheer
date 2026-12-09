<?php

use App\Models\User;
use App\RoleLevel;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('notifications.{user}', function (User|null $user, User|null $manager) {
    if ($user == null || $manager == null || $manager->id !== $user->id) return false;
    return true;
});
