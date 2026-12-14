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
use Inertia\Testing\AssertableInertia;
use Tests\Concerns\MakesUsersOffDuty;
use Tests\TestCase;

class LeaveHandlingTest extends TestCase
{
    use MakesUsersOffDuty;
    use RefreshDatabase;

    private function createLeave(LeaveStatus $status = LeaveStatus::Created): Leave
    {
        $departmentManager = User::factory()->departmentManager()->create([
            'department_id' => Department::factory()->create()->id,
        ]);

        $supervisor = User::factory()->manager()->create([
            'department_id' => $departmentManager->department_id,
        ]);

        $requester = User::factory()->employee()->create([
            'department_id' => $departmentManager->department_id,
        ]);

        return Leave::forceCreate([
            'department_id' => $departmentManager->department_id,
            'requester_id' => $requester->id,
            'supervisor_id' => $supervisor->id,
            'type_id' => LeaveType::firstOrFail()->id,
            'reason' => 'Test vacation',
            'start_on' => now()->addDays(5),
            'end_on' => now()->addDays(10),
            'status' => $status,
        ]);
    }

    // FORWARD

    public function test_manager_can_forward_leave()
    {
        Event::fake([
            LeaveAction::class,
        ]);

        $leave = $this->createLeave();

        $this->actingAs($leave->supervisor);

        $response = $this->patch(route('leaves.forward', $leave));

        $response->assertRedirect(route('leaves.index', ['status' => 'success', 'action' => 'store']));

        $this->assertEquals(LeaveStatus::Forwarded, $leave->fresh()->status);
    }

    public function test_manager_cannot_forward_another_managers_leave()
    {
        $leave = $this->createLeave();

        $otherManager = User::factory()->manager()->create([
            'department_id' => $leave->department_id,
        ]);

        $this->actingAs($otherManager);

        $response = $this->patch(route('leaves.forward', $leave));

        $response->assertRedirect();
        $this->assertEquals(LeaveStatus::Created, $leave->fresh()->status);
    }

    public function test_non_manager_cannot_forward_leave()
    {
        $leave = $this->createLeave();

        $employee = User::factory()->employee()->create([
            'department_id' => $leave->department_id,
        ]);

        $this->actingAs($employee);

        $response = $this->patch(route('leaves.forward', $leave));

        $response->assertRedirect();
        $this->assertEquals(LeaveStatus::Created, $leave->fresh()->status);
    }

    public function test_manager_cannot_forward_leave_that_is_not_created()
    {
        $leave = $this->createLeave(LeaveStatus::Forwarded);

        $this->actingAs($leave->supervisor);

        $response = $this->patch(route('leaves.forward', $leave));

        $response->assertRedirect();
        $this->assertEquals(LeaveStatus::Forwarded, $leave->fresh()->status);
    }

    // APPROVE

    public function test_department_manager_can_approve_forwarded_leave()
    {
        $leave = $this->createLeave(LeaveStatus::Forwarded);

        $this->actingAs($leave->department->getManager());

        $response = $this->patch(route('leaves.approve', $leave));

        $response->assertRedirect(route('leaves.index', ['status' => 'success', 'action' => 'update']));

        $this->assertEquals(LeaveStatus::Approved, $leave->fresh()->status);
    }

    public function test_department_manager_cannot_approve_leave_from_another_department()
    {
        $leave = $this->createLeave(LeaveStatus::Forwarded);

        $otherDepartment = Department::factory()->create();

        $otherDepartmentManager = User::factory()->departmentManager()->create([
            'department_id' => $otherDepartment->id,
        ]);

        $this->actingAs($otherDepartmentManager);

        $response = $this->patch(route('leaves.approve', $leave));

        $response->assertRedirect();
        $this->assertEquals(LeaveStatus::Forwarded, $leave->fresh()->status);
    }

    public function test_non_department_manager_cannot_approve_leave()
    {
        $leave = $this->createLeave(LeaveStatus::Forwarded);

        $this->actingAs($leave->supervisor);

        $response = $this->patch(route('leaves.approve', $leave));

        $response->assertRedirect();
        $this->assertEquals(LeaveStatus::Forwarded, $leave->fresh()->status);
    }

    public function test_department_manager_cannot_approve_leave_that_has_not_been_forwarded()
    {
        $leave = $this->createLeave();

        $this->actingAs($leave->department->getManager());

        $response = $this->patch(route('leaves.approve', $leave));

        $response->assertRedirect();
        $this->assertEquals(LeaveStatus::Created, $leave->fresh()->status);
    }

    // DENY

    public function test_manager_can_deny_created_leave()
    {
        $leave = $this->createLeave();

        $this->actingAs($leave->supervisor);

        $response = $this->patch(route('leaves.deny', $leave));

        $response->assertRedirect(route('leaves.index', ['status' => 'success', 'action' => 'destroy']));

        $this->assertEquals(LeaveStatus::Denied, $leave->fresh()->status);
    }

    public function test_department_manager_can_deny_forwarded_leave()
    {
        $leave = $this->createLeave(LeaveStatus::Forwarded);

        $this->actingAs($leave->department->getManager());

        $response = $this->patch(route('leaves.deny', $leave));

        $response->assertRedirect(route('leaves.index', ['status' => 'success', 'action' => 'destroy']));

        $this->assertEquals(LeaveStatus::Denied, $leave->fresh()->status);
    }

    public function test_manager_cannot_deny_another_managers_leave()
    {
        $leave = $this->createLeave();

        $otherManager = User::factory()->manager()->create([
            'department_id' => $leave->department_id,
        ]);

        $this->actingAs($otherManager);

        $response = $this->patch(route('leaves.deny', $leave));

        $response->assertRedirect();
        $this->assertEquals(LeaveStatus::Created, $leave->fresh()->status);
    }

    public function test_department_manager_cannot_deny_leave_from_another_department()
    {
        $leave = $this->createLeave(LeaveStatus::Forwarded);

        $otherDepartment = Department::factory()->create();

        $otherDepartmentManager = User::factory()->departmentManager()->create([
            'department_id' => $otherDepartment->id,
        ]);

        $this->actingAs($otherDepartmentManager);

        $response = $this->patch(route('leaves.deny', $leave));

        $response->assertRedirect();
        $this->assertEquals(LeaveStatus::Forwarded, $leave->fresh()->status);
    }

    public function test_manager_cannot_deny_leave_that_has_already_been_forwarded()
    {
        $leave = $this->createLeave(LeaveStatus::Forwarded);

        $this->actingAs($leave->supervisor);

        $response = $this->patch(route('leaves.deny', $leave));

        $response->assertRedirect();
        $this->assertEquals(LeaveStatus::Forwarded, $leave->fresh()->status);
    }

    public function test_department_manager_cannot_deny_leave_that_has_not_been_forwarded()
    {
        $leave = $this->createLeave();

        $this->actingAs($leave->department->getManager());

        $response = $this->patch(route('leaves.deny', $leave));

        $response->assertRedirect();
        $this->assertEquals(LeaveStatus::Created, $leave->fresh()->status);
    }

    public function test_employee_cannot_deny_leave()
    {
        $leave = $this->createLeave();

        $employee = User::factory()->employee()->create([
            'department_id' => $leave->department_id,
        ]);

        $this->actingAs($employee);

        $response = $this->patch(route('leaves.deny', $leave));

        $response->assertRedirect();
        $this->assertEquals(LeaveStatus::Created, $leave->fresh()->status);
    }

    // COVER FOR ABSENT MANAGERS

    private function createOfficeManager(): User
    {
        return User::factory()->employee()->create([
            'role_id' => RoleLevel::OfficeManager,
        ]);
    }

    public function test_department_manager_can_approve_when_manager_is_off()
    {
        $leave = $this->createLeave();
        $this->makeOffDuty($leave->supervisor);

        $this->actingAs($leave->department->getManager());

        $response = $this->patch(route('leaves.approve', $leave));

        $response->assertRedirect(route('leaves.index', ['status' => 'success', 'action' => 'update']));
        $this->assertEquals(LeaveStatus::Approved, $leave->fresh()->status);
    }

    public function test_office_manager_can_approve_when_department_manager_is_off()
    {
        $leave = $this->createLeave(LeaveStatus::Forwarded);
        $this->makeOffDuty($leave->department->getManager());

        $this->actingAs($this->createOfficeManager());

        $response = $this->patch(route('leaves.approve', $leave));

        $response->assertRedirect(route('leaves.index', ['status' => 'success', 'action' => 'update']));
        $this->assertEquals(LeaveStatus::Approved, $leave->fresh()->status);
    }

    public function test_office_manager_can_deny_when_both_managers_are_off()
    {
        $leave = $this->createLeave();
        $this->makeOffDuty($leave->supervisor);
        $this->makeOffDuty($leave->department->getManager());

        $this->actingAs($this->createOfficeManager());

        $response = $this->patch(route('leaves.deny', $leave));

        $response->assertRedirect(route('leaves.index', ['status' => 'success', 'action' => 'destroy']));
        $this->assertEquals(LeaveStatus::Denied, $leave->fresh()->status);
    }

    public function test_office_manager_cannot_approve_when_department_manager_is_on_duty()
    {
        $leave = $this->createLeave(LeaveStatus::Forwarded);

        $this->actingAs($this->createOfficeManager());

        $response = $this->patch(route('leaves.approve', $leave));

        $response->assertRedirect(route('dashboard'));
        $this->assertEquals(LeaveStatus::Forwarded, $leave->fresh()->status);
    }

    public function test_administrator_cannot_handle_leave()
    {
        $leave = $this->createLeave(LeaveStatus::Forwarded);

        $this->actingAs(User::factory()->administrator()->create());

        foreach (['forward', 'approve', 'deny'] as $action) {
            $this->patch(route("leaves.$action", $leave))->assertRedirect(route('dashboard'));
        }

        $this->assertEquals(LeaveStatus::Forwarded, $leave->fresh()->status);
    }
}
