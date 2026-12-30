<?php

namespace Tests\Feature\Leave;

use App\Events\LeaveAction;
use App\LeaveStatus;
use App\LeaveWindow;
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

    private function leaveType(string $name): LeaveType
    {
        return LeaveType::where('name', $name)->firstOrFail();
    }

    private function orderLeave(User $user, array $overrides = []): \Illuminate\Testing\TestResponse
    {
        return $this->actingAs($user)->post(route('leaves.store'), array_merge([
            'type_id' => $this->leaveType('Verlof')->id,
            'reason' => 'Vacation',
            'start_on' => now()->addDays(5)->toDateString(),
            'end_on' => now()->addDays(6)->toDateString(),
        ], $overrides));
    }

    // SUCCESSFUL LEAVE REQUESTS

    public function test_user_can_order_multi_day_leave(): void
    {
        Event::fake([LeaveAction::class]);

        $user = User::factory()->employee()->create();

        $response = $this->orderLeave($user);

        $availableDays = $user->getRemainingLeaveDays();
        $activity = Activity::where('subject_type', Leave::class)->latest()->first();

        $response->assertValid();
        $response->assertRedirect();

        $this->assertEquals(28, $availableDays);
        $this->assertNotNull($activity);
    }

    public function test_user_can_order_single_day_leave(): void
    {
        $user = User::factory()->employee()->create();

        $response = $this->orderLeave($user, [
            'type_id' => $this->leaveType('Kerst')->id,
            'start_on' => now()->addDays(5)->toDateString(),
            'end_on' => null
        ]);

        $response->assertValid();
        $this->assertCount(1, $user->fresh()->leaves);
    }

    public function test_user_can_order_current_day_leave_without_dates(): void
    {
        $user = User::factory()->employee()->create();

        $response = $this->actingAs($user)->post(route('leaves.store'), [
            'type_id' => $this->leaveType('Ziek')->id,
            'reason' => 'Sick'
        ]);

        $response->assertValid();
        $this->assertCount(1, $user->fresh()->leaves);
    }

    // DATE VALIDATION

    public function test_user_cannot_order_leave_in_the_past(): void
    {
        $user = User::factory()->employee()->create();

        $response = $this->orderLeave($user, [
            'start_on' => now()->subDays(5)->toDateString(),
        ]);

        $response->assertInvalid(['start_on']);
    }

    public function test_user_cannot_order_multi_day_leave_with_end_date_before_start_date(): void
    {
        $user = User::factory()->employee()->create();

        $response = $this->orderLeave($user, [
            'start_on' => now()->addDays(5)->toDateString(),
            'end_on' => now()->addDays(2)->toDateString(),
        ]);

        $response->assertInvalid(['end_on']);
    }

    public function test_user_cannot_order_single_day_leave_without_start_date(): void
    {
        $user = User::factory()->employee()->create();

        $response = $this->orderLeave($user, [
            'type_id' => $this->leaveType('Kerst')->id,
            'start_on' => null,
        ]);

        $response->assertInvalid(['start_on']);
    }

    public function test_user_cannot_order_multi_day_leave_without_start_date(): void
    {
        $user = User::factory()->employee()->create();

        $response = $this->orderLeave($user, [
            'start_on' => null,
        ]);

        $response->assertInvalid(['start_on']);
    }

    public function test_user_cannot_provide_start_date_for_current_day_leave(): void
    {
        $user = User::factory()->employee()->create();

        $response = $this->orderLeave($user, [
            'type_id' => $this->leaveType('Ziek')->id,
            'start_on' => now()->toDateString(),
        ]);

        $response->assertInvalid(['start_on']);
    }

    public function test_user_cannot_provide_end_date_for_current_day_leave(): void
    {
        $user = User::factory()->employee()->create();

        $response = $this->orderLeave($user, [
            'type_id' => $this->leaveType('Ziek')->id,
            'end_on' => now()->toDateString(),
        ]);

        $response->assertInvalid(['end_on']);
    }

    public function test_user_cannot_provide_end_date_for_single_day_leave(): void
    {
        $user = User::factory()->employee()->create();

        $response = $this->orderLeave($user, [
            'type_id' => $this->leaveType('Kerst')->id,
            'end_on' => now()->addDays(6)->toDateString(),
        ]);

        $response->assertInvalid(['end_on']);
    }

    public function test_user_can_order_multi_day_leave_without_end_date(): void
    {
        $user = User::factory()->employee()->create();

        $response = $this->orderLeave($user, [
            'end_on' => null,
        ]);

        $response->assertValid();
    }

    // OTHER VALIDATION

    public function test_leave_type_is_required(): void
    {
        $user = User::factory()->employee()->create();

        $response = $this->orderLeave($user, [
            'type_id' => null,
        ]);

        $response->assertInvalid(['type_id']);
    }

    public function test_leave_type_must_exist(): void
    {
        $user = User::factory()->employee()->create();

        $response = $this->orderLeave($user, [
            'type_id' => 999999,
        ]);

        $response->assertInvalid(['type_id']);
    }

    public function test_reason_is_required(): void
    {
        $user = User::factory()->employee()->create();

        $response = $this->orderLeave($user, [
            'reason' => null,
        ]);

        $response->assertInvalid(['reason']);
    }

    public function test_reason_must_be_a_string(): void
    {
        $user = User::factory()->employee()->create();

        $response = $this->orderLeave($user, [
            'reason' => ['Vacation'],
        ]);

        $response->assertInvalid(['reason']);
    }

    public function test_reason_cannot_exceed_1024_characters(): void
    {
        $user = User::factory()->employee()->create();

        $response = $this->orderLeave($user, [
            'reason' => str_repeat('a', 1025),
        ]);

        $response->assertInvalid(['reason']);
    }

    public function test_reason_can_contain_1024_characters(): void
    {
        $user = User::factory()->employee()->create();

        $response = $this->orderLeave($user, [
            'reason' => str_repeat('a', 1024),
        ]);

        $response->assertValid();
    }

    // LEAVE BALANCE

    public function test_user_cannot_order_leave_with_insufficient_leave_days(): void
    {
        $user = User::factory()->employee()->create();

        $this->orderLeave($user, [
            'end_on' => now()->addDays(200)->toDateString(),
        ]);

        $this->assertEmpty($user->fresh()->leaves);
    }

    public function test_non_leave_day_types_do_not_consume_leave_days(): void
    {
        $user = User::factory()->employee()->create();

        $this->actingAs($user)->post(route('leaves.store'), [
            'type_id' => $this->leaveType('Ziek')->id,
            'reason' => 'Sick'
        ])->assertValid();

        $this->assertEquals(30, $user->getRemainingLeaveDays());
    }

    // STATUS PER ROLE

    public function test_manager_leave_is_forwarded(): void
    {
        Event::fake([LeaveAction::class]);

        $user = User::factory()->manager()->create();

        $this->orderLeave($user)->assertValid();

        $this->assertEquals(
            LeaveStatus::Forwarded,
            $user->leaves()->sole()->status
        );
    }

    public function test_department_manager_leave_is_approved(): void
    {
        Event::fake([LeaveAction::class]);

        $user = User::factory()->departmentManager()->create();

        $this->orderLeave($user)->assertValid();

        $this->assertEquals(
            LeaveStatus::Approved,
            $user->leaves()->sole()->status
        );

        Event::assertNotDispatched(LeaveAction::class);
    }

    public function test_office_manager_cannot_order_leave(): void
    {
        $user = User::factory()->employee()->create([
            'role_id' => RoleLevel::OfficeManager,
        ]);

        $this->orderLeave($user)->assertForbidden();

        $this->assertEmpty($user->fresh()->leaves);
    }

    // ABSENT MANAGERS

    public function test_leave_stays_created_when_manager_is_off(): void
    {
        Event::fake([LeaveAction::class]);

        $department = Department::factory()->create();

        User::factory()->departmentManager()->create([
            'department_id' => $department->id,
        ]);

        $manager = User::factory()->manager()->create([
            'department_id' => $department->id,
        ]);

        $user = User::factory()->employee()->create([
            'department_id' => $department->id,
            'supervisor_id' => $manager->id,
        ]);

        $this->makeOffDuty($manager);

        $this->orderLeave($user)->assertValid();

        $this->assertEquals(
            LeaveStatus::Created,
            $user->leaves()->sole()->status
        );

        Event::assertDispatchedTimes(LeaveAction::class, 1);
    }

    public function test_every_office_manager_is_notified_when_both_managers_are_off(): void
    {
        Event::fake([LeaveAction::class]);

        $department = Department::factory()->create();

        $departmentManager = User::factory()->departmentManager()->create([
            'department_id' => $department->id,
        ]);

        $manager = User::factory()->manager()->create([
            'department_id' => $department->id,
        ]);

        $user = User::factory()->employee()->create([
            'department_id' => $department->id,
            'supervisor_id' => $manager->id,
        ]);

        User::factory()->count(2)->employee()->create([
            'role_id' => RoleLevel::OfficeManager,
        ]);

        $this->makeOffDuty($manager);
        $this->makeOffDuty($departmentManager);

        $this->orderLeave($user)->assertValid();

        Event::assertDispatchedTimes(
            LeaveAction::class,
            User::where('role_id', RoleLevel::OfficeManager)->count()
        );
    }
}
