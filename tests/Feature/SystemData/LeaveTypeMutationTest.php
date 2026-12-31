<?php

namespace Tests\Feature\SystemData;

use App\LeaveWindow;
use App\Models\LeaveType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Activitylog\Models\Activity;
use Tests\TestCase;

class LeaveTypeMutationTest extends TestCase
{
    use RefreshDatabase;

    private function getPayload($overrides = []): array
    {
        return array_merge([
            'name' => 'Bijzonder',
            'uses_leave_days' => true,
            'window' => LeaveWindow::MultiDay->value
        ], $overrides);
    }

    public function test_guest_cannot_create_leave_type()
    {
        $payload = $this->getPayload();
        $this->post(route('leaveTypes.store'), $payload)
            ->assertRedirect(route('login'));

        $this->assertDatabaseMissing('leave_types', ['name' => $payload['name']]);
    }

    public function test_employee_cannot_create_leave_type()
    {
        $employee = User::factory()->employee()->create();

        $payload = $this->getPayload();
        $this->actingAs($employee)
            ->post(route('leaveTypes.store'), $payload)
            ->assertForbidden();

        $this->assertDatabaseMissing('leave_types', ['name' => $payload['name']]);
    }

    public function test_admin_can_create_leave_type()
    {
        $admin = User::factory()->administrator()->create();

        $payload = $this->getPayload();
        $this->actingAs($admin)
            ->post(route('leaveTypes.store'), $payload)
            ->assertRedirect(route('system-data'));

        $activity = Activity::all()->last();

        $this->assertEquals(LeaveType::class, $activity->subject_type);
        $this->assertEquals($admin->id, $activity->causer_id);

        $this->assertDatabaseHas('leave_types', ['name' => $payload['name']]);
    }


    public function test_admin_can_create_leave_type_with_every_valid_window()
    {
        $admin = User::factory()->administrator()->create();

        foreach (LeaveWindow::cases() as $window) {
            $payload = $this->getPayload([
                'name' => 'Bijzonder ' . $window->value,
                'window' => $window->value,
            ]);

            $this->actingAs($admin)
                ->post(route('leaveTypes.store'), $payload)
                ->assertRedirect(route('system-data'));

            $this->assertDatabaseHas('leave_types', [
                'name' => $payload['name'],
                'window' => $window->value,
            ]);
        }
    }


    public function test_admin_cannot_create_incomplete_leave_type()
    {
        $admin = User::factory()->administrator()->create();

        $payload = [
            'name' => 'Bijzonder',
        ];

        $this->actingAs($admin)
            ->post(route('leaveTypes.store'), $payload)
            ->assertRedirectBackWithErrors();

        $this->assertDatabaseMissing('leave_types', ['name' => $payload['name']]);
    }

    public function test_admin_cannot_create_leave_type_with_invalid_window()
    {
        $admin = User::factory()->administrator()->create();

        $payload = $this->getPayload([
            'window' => 10000
        ]);

        $this->actingAs($admin)
            ->post(route('leaveTypes.store'), $payload)
            ->assertRedirectBackWithErrors();

        $this->assertDatabaseMissing('leave_types', ['name' => $payload['name']]);
    }


    public function test_guest_cannot_update_leave_type()
    {
        $leaveType = LeaveType::factory()->create();

        $this->put(route('leaveTypes.update', ['leaveType' => $leaveType->id]), $this->getPayload())
            ->assertRedirect(route('login'));

        $this->assertDatabaseHas('leave_types', [
            'id' => $leaveType->id,
            'name' => $leaveType->name,
        ]);
    }

    public function test_employee_cannot_update_leave_type()
    {
        $employee = User::factory()->employee()->create();
        $leaveType = LeaveType::factory()->create();

        $this->actingAs($employee)
            ->put(route('leaveTypes.update', ['leaveType' => $leaveType->id]), $this->getPayload())
            ->assertForbidden();

        $this->assertDatabaseHas('leave_types', [
            'id' => $leaveType->id,
            'name' => $leaveType->name,
        ]);
    }

    public function test_admin_can_update_leave_type()
    {
        $admin = User::factory()->administrator()->create();
        $leaveType = LeaveType::factory()->create();

        $payload = $this->getPayload([
            'name' => "Interessant",
            'uses_leave_days' => false,
        ]);
        $this->actingAs($admin)
            ->put(route('leaveTypes.update', ['leaveType' => $leaveType->id]), $payload)
            ->assertRedirect(route('system-data'));

        $activity = Activity::all()->last();

        $this->assertEquals(LeaveType::class, $activity->subject_type);
        $this->assertEquals($admin->id, $activity->causer_id);

        $this->assertDatabaseHas('leave_types', [
            'name' => $payload['name'],
            'id' => $leaveType->id,
            'uses_leave_days' => false
        ]);
    }


    public function test_failed_update_preserves_original_leave_type()
    {
        $admin = User::factory()->administrator()->create();
        $leaveType = LeaveType::factory()->create();

        $originalAttributes = $leaveType->getAttributes();

        $payload = $this->getPayload([
            'name' => 'Changed',
            'window' => 10000,
        ]);

        $this->actingAs($admin)
            ->put(route('leaveTypes.update', ['leaveType' => $leaveType->id]), $payload)
            ->assertRedirectBackWithErrors();

        $this->assertDatabaseHas('leave_types', [
            'id' => $leaveType->id,
            'name' => $originalAttributes['name'],
            'uses_leave_days' => $originalAttributes['uses_leave_days'],
            'window' => $originalAttributes['window'],
        ]);

        $this->assertDatabaseMissing('leave_types', [
            'name' => 'Changed',
        ]);
    }


    public function test_admin_cannot_update_leave_type_with_invalid_window()
    {
        $admin = User::factory()->administrator()->create();
        $leaveType = LeaveType::factory()->create();

        $payload = $this->getPayload([
            'window' => 10000
        ]);

        $this->actingAs($admin)
            ->put(route('leaveTypes.update', ['leaveType' => $leaveType->id]), $payload)
            ->assertRedirectBackWithErrors();

        $this->assertDatabaseMissing('leave_types', ['name' => $payload['name']]);
    }


    public function test_admin_cannot_update_nonexistent_leave_type()
    {
        $admin = User::factory()->administrator()->create();

        $this->actingAs($admin)
            ->put(route('leaveTypes.update', ['leaveType' => PHP_INT_MAX]), $this->getPayload())
            ->assertNotFound();
    }

    public function test_guest_cannot_delete_leave_type()
    {
        $leaveType = LeaveType::factory()->create();

        $this->delete(route('leaveTypes.destroy', ['leaveType' => $leaveType->id]))
            ->assertRedirect(route('login'));

        $this->assertDatabaseHas('leave_types', ['id' => $leaveType->id]);
    }

    public function test_employee_cannot_delete_leave_type()
    {
        $employee = User::factory()->employee()->create();
        $leaveType = LeaveType::factory()->create();

        $this->actingAs($employee)
            ->delete(route('leaveTypes.destroy', ['leaveType' => $leaveType->id]))
            ->assertForbidden();

        $this->assertDatabaseHas('leave_types', ['id' => $leaveType->id]);
    }


    public function test_admin_can_delete_leave_type() {
        $admin = User::factory()->administrator()->create();
        $leaveType = LeaveType::factory()->create();

        $this->actingAs($admin)
            ->delete(route('leaveTypes.destroy', ['leaveType' => $leaveType->id]))
            ->assertRedirect(route('system-data'));

        $activity = Activity::all()->last();

        $this->assertEquals(LeaveType::class, $activity->subject_type);
        $this->assertEquals($admin->id, $activity->causer_id);

        $this->assertSoftDeleted('leave_types', ['id' => $leaveType->id]);
    }

    public function test_admin_cannot_delete_nonexistent_leave_type()
    {
        $admin = User::factory()->administrator()->create();

        $this->actingAs($admin)
            ->delete(route('leaveTypes.destroy', ['leaveType' => PHP_INT_MAX]))
            ->assertNotFound();
    }
}
