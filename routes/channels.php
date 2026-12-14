<?php

use App\Models\User;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('notifications.{user}', function (?User $user, ?User $manager) {
    if ($user == null || $manager == null || $manager->id !== $user->id) {
        return false;
    }

    return true;
});
