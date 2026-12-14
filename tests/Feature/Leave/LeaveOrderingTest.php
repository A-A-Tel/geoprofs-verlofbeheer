<?php

namespace Tests\Feature\Leave;

use App\Events\LeaveAction;
use App\Models\Leave;
use App\Models\LeaveType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Spatie\Activitylog\Models\Activity;
use Tests\TestCase;

class LeaveOrderingTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_order_leave()
    {
        Event::fake([
            LeaveAction::class,
        ]);

        $leaveType = LeaveType::where('name', 'Verlof')->firstOrFail();
        $user = User::factory()->employee()->create();
        $user->save();
        auth()->login($user);

        $request = $this->post(route('leaves.store'), [
            'type' => $leaveType->id,
            'reason' => 'Vacation',
            'start_on' => now(),
            'end_on' => now()->addDays(24),
        ]);

        $availableDays = $user->getRemainingLeaveDays();

        $activity = Activity::all()->last();

        var_dump(Activity::all());

        $request->assertValid();
        $request->assertRedirect();
        $this->assertEquals(5, $availableDays);
        $this->assertEquals(Leave::class, $activity->subject_type);
    }

    public function test_user_cannot_order_leave_in_the_past()
    {
        $leaveType = LeaveType::where('name', 'Verlof')->firstOrFail();
        $user = User::factory()->employee()->create();
        $this->actingAs($user);

        $response = $this->post(route('leaves.store'), [
            'type' => $leaveType->id,
            'reason' => 'Past Vacation',
            'start_on' => now()->subDays(5),
        ]);

        $response->assertInvalid(['start_on']);
    }

    public function test_user_cannot_order_leave_with_end_date_before_start_date()
    {
        $leaveType = LeaveType::where('name', 'Verlof')->firstOrFail();
        $user = User::factory()->employee()->create();
        $this->actingAs($user);

        $response = $this->post(route('leaves.store'), [
            'type' => $leaveType->id,
            'reason' => 'Time travel',
            'start_on' => now()->addDays(5),
            'end_on' => now()->addDays(2),
        ]);

        $response->assertInvalid(['end_on']);
    }

    public function test_user_cannot_order_leave_if_insufficient_leave_days()
    {
        $leaveType = LeaveType::where('name', 'Verlof')->firstOrFail();
        $user = User::factory()->employee()->create();
        $this->actingAs($user);

        $response = $this->post(route('leaves.store'), [
            'type' => $leaveType->id,
            'reason' => 'Exceeding limit vacation',
            'start_on' => now(),
            'end_on' => now()->addDays(200),
        ]);

        $this->assertEmpty($user->leaves);
    }
}
