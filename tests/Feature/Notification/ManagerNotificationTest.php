<?php

namespace Tests\Feature\Notification;

use App\Events\LeaveAction;
use App\Models\LeaveType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class ManagerNotificationTest extends TestCase
{
    use RefreshDatabase;

    private function order_leave(): void
    {
        $leaveType = LeaveType::where('name', 'Verlof')->firstOrFail();
        $user = User::factory()->employee()->create();

        $this->actingAs($user)
            ->post(route('leaves.store'), [
                'type_id' => $leaveType->id,
                'reason' => 'Vacation',
                'start_on' => now(),
                'end_on' => now()->addDays(24),
            ]);
    }

    public function test_manager_can_connect_to_notifications_room()
    {
        $user = User::factory()->manager()->create();

        $this->actingAs($user)
            ->postJson('/broadcasting/auth', [
                'socket_id' => '123.456',
                'channel_name' => "notifications.$user->id",
            ])
            ->assertOk();
    }

    public function test_guest_cannot_connect_to_notifications_room()
    {
        $user = User::factory()->manager()->create();

        $this->postJson('/broadcasting/auth', [
            'socket_id' => '123.456',
            'channel_name' => "notifications.$user->id",
        ])
            ->assertForbidden();
    }

    public function test_employee_cannot_connect_to_notifications_room()
    {
        $user = User::factory()->employee()->create();

        $this->postJson('/broadcasting/auth', [
            'socket_id' => '123.456',
            'channel_name' => "notifications.$user->id",
        ])
            ->assertForbidden();
    }

    public function test_manager_cannot_connect_to_different_notifications_room()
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

    public function test_leave_event_sent_at_leave_creation()
    {
        Event::fake([
            LeaveAction::class,
        ]);

        $this->order_leave();

        Event::assertDispatched(LeaveAction::class);
    }
}
