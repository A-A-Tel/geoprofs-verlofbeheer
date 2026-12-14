<?php

namespace Tests\Feature\Leave;

use App\Events\LeaveAction;
use App\LeaveStatus;
use App\Models\Department;
use App\Models\Leave;
use App\Models\LeaveType;
use App\Models\User;
use App\RoleLevel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Spatie\Activitylog\Models\Activity;
use Tests\Concerns\MakesUsersOffDuty;
use Tests\TestCase;

class LeaveOrderingTest extends TestCase
{
    use MakesUsersOffDuty;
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

    // STATUS PER ROLE

    private function orderLeave(User $user): void
    {
        $this->actingAs($user)->post(route('leaves.store'), [
            'type' => LeaveType::where('name', 'Verlof')->firstOrFail()->id,
            'reason' => 'Vacation',
            'start_on' => now()->addDays(5),
            'end_on' => now()->addDays(6),
        ])->assertValid();
    }

    public function test_manager_leave_is_forwarded()
    {
        Event::fake([LeaveAction::class]);
        $user = User::factory()->manager()->create();

        $this->orderLeave($user);

        $this->assertEquals(LeaveStatus::Forwarded, $user->leaves()->sole()->status);
    }

    public function test_department_manager_leave_is_approved()
    {
        Event::fake([LeaveAction::class]);
        $user = User::factory()->departmentManager()->create();

        $this->orderLeave($user);

        $this->assertEquals(LeaveStatus::Approved, $user->leaves()->sole()->status);
        Event::assertNotDispatched(LeaveAction::class);
    }

    public function test_office_manager_cannot_order_leave()
    {
        $user = User::factory()->employee()->create(['role_id' => RoleLevel::OfficeManager]);

        $this->actingAs($user)->post(route('leaves.store'), [
            'type' => LeaveType::firstOrFail()->id,
            'reason' => 'Vacation',
            'start_on' => now()->addDays(5),
        ]);

        $this->assertEmpty($user->leaves);
    }

    // ABSENT MANAGERS

    public function test_leave_stays_created_when_manager_is_off()
    {
        Event::fake([LeaveAction::class]);

        $department = Department::factory()->create();
        User::factory()->departmentManager()->create(['department_id' => $department->id]);
        $manager = User::factory()->manager()->create(['department_id' => $department->id]);
        $user = User::factory()->employee()->create([
            'department_id' => $department->id,
            'supervisor_id' => $manager->id,
        ]);
        $this->makeOffDuty($manager);

        $this->orderLeave($user);

        $this->assertEquals(LeaveStatus::Created, $user->leaves()->sole()->status);
        Event::assertDispatchedTimes(LeaveAction::class, 1);
    }

    public function test_every_office_manager_is_notified_when_both_managers_are_off()
    {
        Event::fake([LeaveAction::class]);

        $department = Department::factory()->create();
        $departmentManager = User::factory()->departmentManager()->create(['department_id' => $department->id]);
        $manager = User::factory()->manager()->create(['department_id' => $department->id]);
        $user = User::factory()->employee()->create([
            'department_id' => $department->id,
            'supervisor_id' => $manager->id,
        ]);
        User::factory()->count(2)->employee()->create(['role_id' => RoleLevel::OfficeManager]);
        $this->makeOffDuty($manager);
        $this->makeOffDuty($departmentManager);

        $this->orderLeave($user);

        Event::assertDispatchedTimes(
            LeaveAction::class,
            User::where('role_id', RoleLevel::OfficeManager)->count(),
        );
    }
}
