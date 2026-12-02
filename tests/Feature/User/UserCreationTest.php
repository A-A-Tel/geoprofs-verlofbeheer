<?php

namespace Feature\User;

use App\Models\Department;
use App\Models\User;
use App\RoleLevel;
use App\StaticDepartments;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Activitylog\Models\Activity;
use Tests\TestCase;

class UserCreationTest extends TestCase
{
    use RefreshDatabase;

    private string $endpoint = '/users';

    private function validPayload(array $overrides = []): array
    {
        $departmentManager = User::factory()->departmentManager()->create();

        return array_merge([
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john@example.com',
            'phone_number' => '0612345678',
            'citizen_service_number' => '123456789',
            'started_service_on' => '2025-01-01',
            'annual_leave_days' => 25,
            'password' => 'password123',
            'role_id' => RoleLevel::Employee->value,
            'department_id' => $departmentManager->department_id,
            'supervisor_id' => User::factory()->manager()->create()->id,
        ], $overrides);
    }

    private function actingAsOfficeManager(): User
    {
        $user = User::factory()->officeManager()->create();

        $this->actingAs($user);

        return $user;
    }

    // ---------------------------------------------------------
    // Authorization
    // ---------------------------------------------------------

    public function test_unauthenticated_user_cannot_create_user(): void
    {
        $this->post($this->endpoint, $this->validPayload())
            ->assertRedirect();

        $this->assertDatabaseCount('users', 2);
    }

    public function test_user_without_office_manager_role_cannot_create_user(): void
    {
        $user = User::factory()->employee()->create();

        $this->actingAs($user)
            ->post($this->endpoint, $this->validPayload())
            ->assertForbidden();

        $this->assertDatabaseCount('users', 5);
    }

    public function test_office_manager_can_create_user(): void
    {
        $this->actingAsOfficeManager();

        $payload = $this->validPayload();

        $this->post($this->endpoint, $payload)
            ->assertRedirect();

        $this->assertDatabaseHas('users', [
            'email' => $payload['email'],
        ]);
    }

    // ---------------------------------------------------------
    // Required fields
    // ---------------------------------------------------------

    public function test_required_fields_are_validated(): void
    {
        $this->actingAsOfficeManager();

        $this->post($this->endpoint, [])
            ->assertSessionHasErrors([
                'first_name',
                'last_name',
                'email',
                'phone_number',
                'citizen_service_number',
                'started_service_on',
                'annual_leave_days',
                'password',
                'role_id',
            ]);
    }

    public function test_invalid_email_is_rejected(): void
    {
        $this->actingAsOfficeManager();

        $this->post($this->endpoint, $this->validPayload([
            'email' => 'invalid-email',
        ]))->assertSessionHasErrors('email');
    }

    public function test_duplicate_email_is_rejected(): void
    {
        $this->actingAsOfficeManager();

        $user = User::factory()->employee()->create();

        $this->post($this->endpoint, $this->validPayload([
            'email' => $user->email,
        ]))->assertSessionHasErrors('email');
    }

    public function test_invalid_role_is_rejected(): void
    {
        $this->actingAsOfficeManager();

        $this->post($this->endpoint, $this->validPayload([
            'role_id' => 999,
        ]))->assertSessionHasErrors('role_id');
    }

    public function test_invalid_department_is_rejected(): void
    {
        $this->actingAsOfficeManager();

        $this->post($this->endpoint, $this->validPayload([
            'department_id' => 999,
        ]))->assertSessionHasErrors('department_id');
    }

    public function test_invalid_supervisor_is_rejected(): void
    {
        $this->actingAsOfficeManager();

        $this->post($this->endpoint, $this->validPayload([
            'supervisor_id' => 999,
        ]))->assertSessionHasErrors('supervisor_id');
    }

    // ---------------------------------------------------------
    // Annual leave validation
    // ---------------------------------------------------------

    public function test_annual_leave_days_must_be_between_zero_and_255(): void
    {
        $this->actingAsOfficeManager();

        foreach ([-1, 256] as $days) {
            $this->post($this->endpoint, $this->validPayload([
                'annual_leave_days' => $days,
            ]))->assertSessionHasErrors('annual_leave_days');
        }
    }

    // ---------------------------------------------------------
    // Special roles
    // ---------------------------------------------------------

    public function test_administrator_is_automatically_assigned_to_ict(): void
    {
        $this->actingAsOfficeManager();

        $payload = $this->validPayload([
            'role_id' => RoleLevel::Administrator->value,
            'department_id' => StaticDepartments::Ict->value,
        ]);

        $this->post($this->endpoint, $payload)
            ->assertRedirect();

        $this->assertDatabaseHas('users', [
            'email' => $payload['email'],
            'department_id' => StaticDepartments::Ict->value,
            'supervisor_id' => null,
        ]);
    }

    public function test_office_manager_is_automatically_assigned_to_office(): void
    {
        $this->actingAsOfficeManager();

        $payload = $this->validPayload([
            'role_id' => RoleLevel::OfficeManager->value,
            'department_id' => StaticDepartments::Office->value,
        ]);

        $this->post($this->endpoint, $payload)
            ->assertRedirect();

        $this->assertDatabaseHas('users', [
            'email' => $payload['email'],
            'department_id' => StaticDepartments::Office->value,
            'supervisor_id' => null,
        ]);
    }

    public function test_administrator_cannot_be_assigned_to_another_department(): void
    {
        $this->actingAsOfficeManager();

        $department = Department::factory()->create();

        $this->post($this->endpoint, $this->validPayload([
            'role_id' => RoleLevel::Administrator->value,
            'department_id' => $department->id,
        ]))->assertSessionHasErrors('role_id');
    }

    public function test_office_manager_cannot_be_assigned_to_another_department(): void
    {
        $this->actingAsOfficeManager();

        $department = Department::factory()->create();

        $this->post($this->endpoint, $this->validPayload([
            'role_id' => RoleLevel::OfficeManager->value,
            'department_id' => $department->id,
        ]))->assertSessionHasErrors('role_id');
    }

    public function test_regular_roles_cannot_be_assigned_to_static_departments(): void
    {
        $this->actingAsOfficeManager();

        foreach (StaticDepartments::cases() as $department) {
            $this->post($this->endpoint, $this->validPayload([
                'role_id' => RoleLevel::Employee->value,
                'department_id' => $department->value,
            ]))->assertSessionHasErrors('role_id');
        }
    }

    // ---------------------------------------------------------
    // Employee
    // ---------------------------------------------------------

    public function test_employee_requires_a_supervisor(): void
    {
        $this->actingAsOfficeManager();

        $this->post($this->endpoint, $this->validPayload([
            'role_id' => RoleLevel::Employee->value,
            'supervisor_id' => null,
        ]))->assertSessionHasErrors('role_id');
    }

    public function test_employee_can_be_created_with_a_supervisor(): void
    {
        $this->actingAsOfficeManager();

        $supervisor = User::factory()->manager()->create();

        $payload = $this->validPayload([
            'role_id' => RoleLevel::Employee->value,
            'supervisor_id' => $supervisor->id,
        ]);

        $this->post($this->endpoint, $payload)
            ->assertRedirect();

        $this->assertDatabaseHas('users', [
            'email' => $payload['email'],
            'supervisor_id' => $supervisor->id,
        ]);
    }

    public function test_manager_cannot_be_created_without_department_manager(): void
    {
        $this->actingAsOfficeManager();

        $department = Department::factory()->create();

        $this->post($this->endpoint, $this->validPayload([
            'role_id' => RoleLevel::Manager->value,
            'department_id' => $department->id,
        ]))->assertSessionHasErrors('department_id');
    }
}
