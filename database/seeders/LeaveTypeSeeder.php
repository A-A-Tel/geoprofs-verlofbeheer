<?php

namespace Database\Seeders;

use App\LeaveWindow;
use App\Models\LeaveType;
use Illuminate\Database\Seeder;

class LeaveTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $leave = LeaveType::create(['name' => 'Verlof', 'uses_leave_days' => true, 'window' => LeaveWindow::MultiDay]);
        $sick = LeaveType::create(['name' => 'Ziek', 'uses_leave_days' => false, 'window' => LeaveWindow::CurrentDay]);
        $christmas = LeaveType::create(['name' => 'Kerst', 'uses_leave_days' => true, 'window' => LeaveWindow::SingleDay]);

        $leave->save();
        $sick->save();
        $christmas->save();
    }
}
