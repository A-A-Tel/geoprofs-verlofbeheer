<?php

namespace Tests\Feature\SystemData;

use App\Models\Department;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Activitylog\Models\Activity;
use Tests\TestCase;

class DepartmentMutationTest extends TestCase
{
    use RefreshDatabase;

    private function getPayload($overrides = []): array
    {
        return array_merge([
            'name' => 'HRM',
        ], $overrides);
    }

    public function test_guest_cannot_create_department()
    {
        $payload = $this->getPayload();

        $this->post(route('departments.store'), $payload)
            ->assertRedirect('login');

        $this->assertDatabaseMissing('departments', ['name' => $payload['name']]);
    }

    public function test_employee_cannot_create_department()
    {
        $employee = User::factory()->employee()->create();

        $payload = $this->getPayload();

        $this->actingAs($employee)
            ->post(route('departments.store'), $payload)
            ->assertForbidden();

        $this->assertDatabaseMissing('departments', ['name' => $payload['name']]);
    }

    public function test_admin_can_create_department()
    {
        $admin = User::factory()->administrator()->create();

        $payload = $this->getPayload();

        $this->actingAs($admin)
            ->post(route('departments.store'), $payload)
            ->assertRedirect(route('system-data'));

        $activity = Activity::all()->last();

        $this->assertEquals(Department::class, $activity->subject_type);
        $this->assertEquals($admin->id, $activity->causer_id);

        $this->assertDatabaseHas('departments', ['name' => $payload['name']]);
    }

    public function test_admin_cannot_create_department_with_invalid_payload()
    {
        $admin = User::factory()->administrator()->create();

        $payload = [];

        $this->actingAs($admin)
            ->post(route('departments.store'), $payload)
            ->assertRedirectBackWithErrors();
    }

    public function test_admin_cannot_create_department_with_empty_name()
    {
        $admin = User::factory()->administrator()->create();

        $payload = [
            'name' => '',
        ];

        $this->actingAs($admin)
            ->post(route('departments.store'), $payload)
            ->assertRedirectBackWithErrors();

        $this->assertDatabaseMissing('departments', ['name' => $payload['name']]);
    }

    public function test_admin_cannot_create_department_with_too_long_name()
    {
        $admin = User::factory()->administrator()->create();

        $payload = [
            'name' => 'max32charsxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx',
        ];

        $this->actingAs($admin)
            ->post(route('departments.store'), $payload)
            ->assertRedirectBackWithErrors();

        $this->assertDatabaseMissing('departments', ['name' => $payload['name']]);
    }

    public function test_guest_cannot_update_department()
    {
        $payload = $this->getPayload();
        $department = Department::factory()->create();

        $this->put(route('departments.update', ['department' => $department->id]), $payload)
            ->assertRedirect('login');

        $this->assertDatabaseHas('departments', ['id' => $department->id, 'name' => $department->name]);
        $this->assertDatabaseMissing('departments', ['name' => $payload['name']]);
    }

    public function test_employee_cannot_update_department()
    {
        $employee = User::factory()->employee()->create();

        $payload = $this->getPayload();
        $department = Department::factory()->create();

        $this->actingAs($employee)
            ->put(route('departments.update', ['department' => $department->id]), $payload)
            ->assertForbidden('login');

        $this->assertDatabaseHas('departments', ['id' => $department->id, 'name' => $department->name]);
        $this->assertDatabaseMissing('departments', ['name' => $payload['name']]);
    }

    public function test_admin_can_update_department()
    {
        $admin = User::factory()->administrator()->create();

        $payload = $this->getPayload();
        $department = Department::factory()->create();

        $this->actingAs($admin)
            ->put(route('departments.update', ['department' => $department->id]), $payload)
            ->assertRedirect(route('system-data'));

        $activity = Activity::all()->last();

        $this->assertEquals(Department::class, $activity->subject_type);
        $this->assertEquals($admin->id, $activity->causer_id);

        $this->assertDatabaseHas('departments', ['id' => $department->id, 'name' => $payload['name']]);
        $this->assertDatabaseMissing('departments', ['id' => $department->id, 'name' => $department->name]);
    }

    public function test_admin_cannot_update_department_with_empty_name()
    {
        $admin = User::factory()->administrator()->create();
        $department = Department::factory()->create();

        $payload = [
            'name' => '',
        ];

        $this->actingAs($admin)
            ->put(route('departments.update', ['department' => $department->id]), $payload)
            ->assertRedirectBackWithErrors();

        $this->assertDatabaseMissing('departments', ['name' => $payload['name']]);
        $this->assertDatabaseHas('departments', ['id' => $department->id, 'name' => $department->name]);
    }

    public function test_admin_cannot_update_department_with_too_long_name()
    {
        $admin = User::factory()->administrator()->create();
        $department = Department::factory()->create();

        $payload = [
            'name' => 'max32charsxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx',
        ];

        $this->actingAs($admin)
            ->post(route('departments.store'), $payload)
            ->assertRedirectBackWithErrors();

        $this->assertDatabaseMissing('departments', ['name' => $payload['name']]);
        $this->assertDatabaseHas('departments', ['id' => $department->id, 'name' => $department->name]);
    }

    public function test_guest_cannot_delete_department()
    {
        $department = Department::factory()->create();

        $this->delete(route('departments.destroy', ['department' => $department->id]))
            ->assertRedirect('login');

        $this->assertDatabaseHas('departments', ['id' => $department->id, 'name' => $department->name]);
    }

    public function test_employee_cannot_delete_department()
    {
        $employee = User::factory()->employee()->create();
        $payload = $this->getPayload();

        $this->actingAs($employee)
            ->delete(route('departments.destroy', ['department' => $employee->id]))
            ->assertForbidden();

        $this->assertDatabaseMissing('departments', ['id' => $employee->id, 'name' => $employee->name]);
    }

    public function test_admin_cannot_delete_department_with_empty_name()
    {
        $admin = User::factory()->administrator()->create();
        $department = Department::factory()->create();

        $this->actingAs($admin)
            ->delete(route('departments.destroy', ['department' => $department->id]))
            ->assertRedirect(route('system-data'));

        $this->assertSoftDeleted('departments', ['id' => $department->id, 'name' => $department->name]);
    }
}
