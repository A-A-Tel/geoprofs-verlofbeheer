<?php

namespace Tests\Feature\User;

use App\Models\Department;
use App\Models\User;
use App\RoleLevel;
use App\StaticDepartments;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class UserUpdatingTest extends TestCase
{
    use RefreshDatabase;

    private function actingAsOfficeManager(): User
    {
        $user = User::factory()->officeManager()->create();

        $this->actingAs($user);

        return $user;
    }

    private function createRegularDepartment(): Department
    {
        return Department::factory()->create();
    }

    private function createUser(array $overrides = []): User
    {
        return User::factory()->employee()->create($overrides);
    }

    private function updateUser(User $user, array $data): TestResponse
    {
        return $this->put('/users/' . $user->id, $data);
    }

    // ---------------------------------------------------------
    // Basic updates
    // ---------------------------------------------------------

    public function test_office_manager_can_update_user(): void
    {
        $this->actingAsOfficeManager();

        $user = $this->createUser();

        $this->updateUser($user, [
            'first_name' => 'Jane',
        ])->assertRedirect();

        $this->assertDatabaseHas('user_data', [
            'user_id' => $user->id,
            'first_name' => 'Jane',
        ]);
    }

    public function test_partial_update_does_not_change_other_fields(): void
    {
        $this->actingAsOfficeManager();

        $user = $this->createUser();

        $originalLastName = $user->data->last_name;
        $originalEmail = $user->email;

        $this->updateUser($user, [
            'first_name' => 'Jane',
        ])->assertRedirect();

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'email' => $originalEmail,
        ]);

        $this->assertDatabaseHas('user_data', [
            'user_id' => $user->id,
            'first_name' => 'Jane',
            'last_name' => $originalLastName,
        ]);
    }

    public function test_empty_update_is_allowed(): void
    {
        $this->actingAsOfficeManager();

        $user = $this->createUser();

        $this->updateUser($user, [])
            ->assertRedirect();

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'email' => $user->email,
        ]);
    }

    // ---------------------------------------------------------
    // Field validation
    // ---------------------------------------------------------

    public function test_first_name_cannot_exceed_32_characters(): void
    {
        $this->actingAsOfficeManager();

        $user = $this->createUser();

        $this->updateUser($user, [
            'first_name' => str_repeat('a', 33),
        ])->assertSessionHasErrors('first_name');
    }

    public function test_last_name_cannot_exceed_32_characters(): void
    {
        $this->actingAsOfficeManager();

        $user = $this->createUser();

        $this->updateUser($user, [
            'last_name' => str_repeat('a', 33),
        ])->assertSessionHasErrors('last_name');
    }

    public function test_invalid_email_is_rejected(): void
    {
        $this->actingAsOfficeManager();

        $user = $this->createUser();

        $this->updateUser($user, [
            'email' => 'invalid-email',
        ])->assertSessionHasErrors('email');
    }

    public function test_user_can_keep_their_own_email(): void
    {
        $this->actingAsOfficeManager();

        $user = $this->createUser();

        $this->updateUser($user, [
            'email' => $user->email,
        ])->assertRedirect();
    }

    public function test_email_must_be_unique(): void
    {
        $this->actingAsOfficeManager();

        $user = $this->createUser();
        $otherUser = $this->createUser([
            'email' => 'other@example.com',
        ]);

        $this->updateUser($user, [
            'email' => $otherUser->email,
        ])->assertSessionHasErrors('email');
    }

    public function test_phone_number_cannot_exceed_16_characters(): void
    {
        $this->actingAsOfficeManager();

        $user = $this->createUser();

        $this->updateUser($user, [
            'phone_number' => str_repeat('1', 17),
        ])->assertSessionHasErrors('phone_number');
    }

    public function test_citizen_service_number_cannot_exceed_9_characters(): void
    {
        $this->actingAsOfficeManager();

        $user = $this->createUser();

        $this->updateUser($user, [
            'citizen_service_number' => str_repeat('1', 10),
        ])->assertSessionHasErrors('citizen_service_number');
    }

    public function test_started_service_on_must_be_a_valid_date(): void
    {
        $this->actingAsOfficeManager();

        $user = $this->createUser();

        $this->updateUser($user, [
            'started_service_on' => 'not-a-date',
        ])->assertSessionHasErrors('started_service_on');
    }

    public function test_annual_leave_days_must_be_between_zero_and_255(): void
    {
        $this->actingAsOfficeManager();

        $user = $this->createUser();

        foreach ([-1, 256] as $days) {
            $this->updateUser($user, [
                'annual_leave_days' => $days,
            ])->assertSessionHasErrors('annual_leave_days');
        }
    }

    public function test_invalid_role_is_rejected(): void
    {
        $this->actingAsOfficeManager();

        $user = $this->createUser();

        $this->updateUser($user, [
            'role_id' => 999,
        ])->assertSessionHasErrors('role_id');
    }

    public function test_invalid_department_is_rejected(): void
    {
        $this->actingAsOfficeManager();

        $user = $this->createUser();

        $this->updateUser($user, [
            'department_id' => 999,
        ])->assertSessionHasErrors('department_id');
    }

    public function test_invalid_supervisor_is_rejected(): void
    {
        $this->actingAsOfficeManager();

        $user = $this->createUser();

        $this->updateUser($user, [
            'supervisor_id' => 999,
        ])->assertSessionHasErrors('supervisor_id');
    }

    // ---------------------------------------------------------
    // Scenario 1:
    // role_id absent, department_id present
    // ---------------------------------------------------------

    public function test_special_role_cannot_change_department_without_changing_role(): void
    {
        $this->actingAsOfficeManager();

        $department = $this->createRegularDepartment();

        foreach ([RoleLevel::Administrator, RoleLevel::OfficeManager] as $role) {
            $user = $this->createUser([
                'role_id' => $role->value,
            ]);

            $this->updateUser($user, [
                'department_id' => $department->id,
            ])->assertRedirect();

            $this->assertDatabaseMissing('users', [
                'id' => $user->id,
                'department_id' => $department->id,
            ]);
        }
    }

    public function test_regular_role_can_change_department_without_changing_role(): void
    {
        $this->actingAsOfficeManager();

        $user = $this->createUser();
        $departmentManager = User::factory()->departmentManager()->create();

        $this->updateUser($user, [
            'department_id' => $departmentManager->department_id,
        ])->assertRedirect();

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'department_id' => $departmentManager->department_id,
        ]);
    }

    // ---------------------------------------------------------
    // Scenario 2:
    // role_id present, department_id present
    // ---------------------------------------------------------

    public function test_administrator_can_be_assigned_to_ict(): void
    {
        $this->actingAsOfficeManager();

        $user = $this->createUser();

        $this->updateUser($user, [
            'role_id' => RoleLevel::Administrator->value,
            'department_id' => StaticDepartments::Ict->value,
        ])->assertRedirect();

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'role_id' => RoleLevel::Administrator->value,
            'department_id' => StaticDepartments::Ict->value,
        ]);
    }

    public function test_office_manager_can_be_assigned_to_office(): void
    {
        $this->actingAsOfficeManager();

        $user = $this->createUser();

        $this->updateUser($user, [
            'role_id' => RoleLevel::OfficeManager->value,
            'department_id' => StaticDepartments::Office->value,
        ])->assertRedirect();

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'role_id' => RoleLevel::OfficeManager->value,
            'department_id' => StaticDepartments::Office->value,
        ]);
    }

    public function test_administrator_cannot_be_assigned_to_another_department(): void
    {
        $this->actingAsOfficeManager();

        $user = $this->createUser();
        $department = $this->createRegularDepartment();

        $this->updateUser($user, [
            'role_id' => RoleLevel::Administrator->value,
            'department_id' => $department->id,
        ])->assertSessionHasErrors('role_id');
    }

    public function test_office_manager_cannot_be_assigned_to_another_department(): void
    {
        $this->actingAsOfficeManager();

        $user = $this->createUser();
        $department = $this->createRegularDepartment();

        $this->updateUser($user, [
            'role_id' => RoleLevel::OfficeManager->value,
            'department_id' => $department->id,
        ])->assertSessionHasErrors('role_id');
    }

    public function test_regular_role_cannot_be_assigned_to_static_departments(): void
    {
        $this->actingAsOfficeManager();

        $user = $this->createUser();

        foreach (StaticDepartments::cases() as $department) {
            $this->updateUser($user, [
                'role_id' => RoleLevel::Employee->value,
                'department_id' => $department->value,
            ])->assertSessionHasErrors('role_id');
        }
    }

    // ---------------------------------------------------------
    // Scenario 3:
    // role_id present, department_id absent
    // ---------------------------------------------------------

    public function test_special_role_can_be_assigned_without_department_change(): void
    {
        $this->actingAsOfficeManager();

        $department = $this->createRegularDepartment();

        $user = $this->createUser([
            'department_id' => $department->id,
        ]);

        $this->updateUser($user, [
            'role_id' => RoleLevel::Administrator->value,
        ])->assertRedirect();

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'role_id' => RoleLevel::Administrator->value,
            'department_id' => StaticDepartments::Ict->value,
        ]);
    }

    public function test_regular_role_cannot_be_assigned_if_current_department_is_ict(): void
    {
        $this->actingAsOfficeManager();

        $user = $this->createUser([
            'role_id' => RoleLevel::Administrator->value,
            'department_id' => StaticDepartments::Ict->value,
        ]);

        $this->updateUser($user, [
            'role_id' => RoleLevel::Employee->value,
        ])->assertSessionHasErrors('role_id');
    }

    public function test_regular_role_cannot_be_assigned_if_current_department_is_office(): void
    {
        $this->actingAsOfficeManager();

        $user = $this->createUser([
            'role_id' => RoleLevel::OfficeManager->value,
            'department_id' => StaticDepartments::Office->value,
        ]);

        $this->updateUser($user, [
            'role_id' => RoleLevel::Employee->value,
        ])->assertSessionHasErrors('role_id');
    }

    public function test_regular_role_can_be_changed_if_current_department_is_not_static(): void
    {
        $this->actingAsOfficeManager();


        $user = $this->createUser();

        $this->updateUser($user, [
            'role_id' => RoleLevel::Manager->value,
        ])->assertRedirect();

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'role_id' => RoleLevel::Manager->value,
            'department_id' => $user->department_id,
        ]);
    }
}
