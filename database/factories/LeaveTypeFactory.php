<?php

namespace Database\Factories;

use App\LeaveWindow;
use App\Models\LeaveType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LeaveType>
 */
class LeaveTypeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->word(),
            'uses_leave_days' => true,
            'window' => LeaveWindow::MultiDay->value,
        ];
    }
}
