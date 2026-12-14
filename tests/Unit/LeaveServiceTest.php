<?php

namespace Tests\Unit;

use App\LeaveStatus;
use App\Models\Department;
use App\Models\Leave;
use App\Models\LeaveType;
use App\Models\User;
use App\RoleLevel;
use App\Services\LeaveService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\MakesUsersOffDuty;
use Tests\TestCase;

class LeaveServiceTest extends TestCase
{
    use MakesUsersOffDuty;
    use RefreshDatabase;

    private LeaveService $service;

    private User $departmentManager;

    private User $manager;

    private User $employee;

    private User $officeManager;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = new LeaveService;
        $department = Department::factory()->create();

        $this->departmentManager = User::factory()->departmentManager()->create([
            'department_id' => $department->id,
        ]);
        $this->manager = User::factory()->manager()->create([
            'department_id' => $department->id,
        ]);
        $this->employee = User::factory()->employee()->create([
            'department_id' => $department->id,
            'supervisor_id' => $this->manager->id,
        ]);
        $this->officeManager = User::factory()->employee()->create([
            'role_id' => RoleLevel::OfficeManager,
        ]);
    }

    private function createLeave(LeaveStatus $status): Leave
    {
        return Leave::forceCreate([
            'department_id' => $this->employee->department_id,
            'requester_id' => $this->employee->id,
            'supervisor_id' => $this->manager->id,
            'type_id' => LeaveType::firstOrFail()->id,
            'reason' => 'Test vacation',
            'start_on' => now()->addDays(5),
            'end_on' => now()->addDays(10),
            'status' => $status,
        ]);
    }

    /** Asserts whether the manager, department manager and office manager may approve or forward. */
    private function assertAuthority(Leave $leave, bool $manager, bool $department, bool $office): void
    {
        $leave = $leave->fresh();

        $this->assertSame($manager, $this->service->canForward($this->manager, $leave), 'manager');
        $this->assertSame($department, $this->service->canApprove($this->departmentManager, $leave), 'department manager');
        $this->assertSame($office, $this->service->canApprove($this->officeManager, $leave), 'office manager');
    }

    public function test_new_leave_belongs_to_the_manager(): void
    {
        $this->assertAuthority($this->createLeave(LeaveStatus::Created), true, false, false);
    }

    public function test_forwarded_leave_belongs_to_the_department_manager(): void
    {
        $this->assertAuthority($this->createLeave(LeaveStatus::Forwarded), false, true, false);
    }

    public function test_absent_manager_hands_over_to_the_department_manager(): void
    {
        $leave = $this->createLeave(LeaveStatus::Created);
        $this->makeOffDuty($this->manager);

        $this->assertAuthority($leave, true, true, false);
    }

    public function test_absent_department_manager_hands_over_to_the_office_manager(): void
    {
        $leave = $this->createLeave(LeaveStatus::Forwarded);
        $this->makeOffDuty($this->departmentManager);

        $this->assertAuthority($leave, false, true, true);
    }

    public function test_office_manager_waits_while_the_manager_is_on_duty(): void
    {
        $leave = $this->createLeave(LeaveStatus::Created);
        $this->makeOffDuty($this->departmentManager);

        $this->assertAuthority($leave, true, false, false);
    }

    public function test_nobody_can_act_on_a_closed_leave(): void
    {
        $this->makeOffDuty($this->departmentManager);

        $this->assertAuthority($this->createLeave(LeaveStatus::Approved), false, false, false);
        $this->assertAuthority($this->createLeave(LeaveStatus::Denied), false, false, false);
    }

    public function test_department_without_a_manager_is_covered_by_the_office_manager(): void
    {
        $leave = $this->createLeave(LeaveStatus::Forwarded);
        $this->departmentManager->forceFill(['role_id' => RoleLevel::Employee])->save();

        $this->assertTrue($this->service->canApprove($this->officeManager, $leave));
    }

    public function test_pending_list_follows_the_absence_chain(): void
    {
        $leave = $this->createLeave(LeaveStatus::Created);
        $ids = fn (User $user) => $this->service->pendingFor($user)->pluck('id');

        $this->assertContains($leave->id, $ids($this->manager));
        $this->assertNotContains($leave->id, $ids($this->departmentManager));

        $this->makeOffDuty($this->manager);
        $this->assertContains($leave->id, $ids($this->departmentManager));
        $this->assertNotContains($leave->id, $ids($this->officeManager));

        $this->makeOffDuty($this->departmentManager);
        $this->assertContains($leave->id, $ids($this->officeManager));
    }
}
