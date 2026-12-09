<?php

namespace Tests\Feature\Notification;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ManagerNotificationTest extends TestCase
{
    use RefreshDatabase;

    function test_manager_can_connect_to_notifications_room()
    {
        $user = User::factory()->manager()->create();

        $this->actingAs($user)
            ->postJson('/broadcasting/auth', [
                'socket_id' => '123.456',
                'channel_name' => "notifications.$user->id",
            ])
            ->assertOk();
    }

    function test_guest_cannot_connect_to_notifications_room()
    {
        $user = User::factory()->manager()->create();

        $this->postJson('/broadcasting/auth', [
            'socket_id' => '123.456',
            'channel_name' => "notifications.$user->id",
        ])
            ->assertForbidden();
    }

    function test_employee_cannot_connect_to_notifications_room()
    {
        $user = User::factory()->employee()->create();

        $this->postJson('/broadcasting/auth', [
            'socket_id' => '123.456',
            'channel_name' => "notifications.$user->id",
        ])
            ->assertForbidden();
    }

    function test_manager_cannot_connect_to_different_notifications_room()
    {
        $roomOwner = User::factory()->employee()->create();
        $user = User::factory()->employee()->create();

        $this->actingAs($user)
            ->postJson('/broadcasting/auth', [
            'socket_id' => '123.456',
            'channel_name' => "notifications.$roomOwner->id",
        ])
            ->assertForbidden();
    }
}
