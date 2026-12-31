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
