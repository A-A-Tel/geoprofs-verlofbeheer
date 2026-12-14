<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Role;
use App\Models\User;
use App\Models\UserData;
use App\Models\UserSetting;
use App\RoleLevel;
use App\StaticDepartments;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Date;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $testPassword = 'Hallo12345%';

        $administrator = new User([
            'email' => 'admin.istrator@bedrijf.nl',
            'password' => $testPassword,
        ]);
        $administrator->role()->associate(Role::findOrFail(RoleLevel::Administrator));
        $administrator->department()->associate(Department::findOrFail(StaticDepartments::Ict->value));
        $administrator->save();

        $officeManager = new User([
            'email' => 'kan.toor@bedrijf.nl',
            'password' => $testPassword,
        ]);
        $officeManager->role()->associate(Role::findOrFail(RoleLevel::OfficeManager));
        $officeManager->department()->associate(Department::where('name', 'Office')->firstOrFail());
        $officeManager->save();

        $departmentManager = new User([
            'email' => 'afd.eling@bedrijf.nl',
            'password' => $testPassword,
        ]);
        $departmentManager->role()->associate(Role::findOrFail(RoleLevel::DepartmentManager));
        $departmentManager->department()->associate(Department::where('name', 'Geodesy')->firstOrFail());
        $departmentManager->save();

        $manager = new User([
            'email' => 'man.ager@bedrijf.nl',
            'password' => $testPassword,
        ]);
        $manager->role()->associate(Role::findOrFail(RoleLevel::Manager));
        $manager->department()->associate(Department::where('name', 'Geodesy')->firstOrFail());
        $manager->supervisor()->associate($departmentManager);
        $manager->save();

        $employee = new User([
            'email' => 'regu.larjoe@bedrijf.nl',
            'password' => $testPassword,
        ]);
        $employee->role()->associate(Role::findOrFail(RoleLevel::Employee));
        $employee->department()->associate(Department::where('name', 'Geodesy')->firstOrFail());
        $employee->supervisor()->associate($manager);
        $employee->save();

        $employeeSetting = new UserSetting;
        $employeeSetting->user()->associate($employee);
        $employeeSetting->save();

        $managerSetting = new UserSetting;
        $managerSetting->user()->associate($manager);
        $managerSetting->save();

        $departmentManagerSetting = new UserSetting;
        $departmentManagerSetting->user()->associate($departmentManager);
        $departmentManagerSetting->save();

        $officeManagerSetting = new UserSetting;
        $officeManagerSetting->user()->associate($officeManager);
        $officeManagerSetting->save();

        $administratorSetting = new UserSetting;
        $administratorSetting->user()->associate($administrator);
        $administratorSetting->save();

        $employeeData = new UserData([
            'first_name' => 'Regu',
            'last_name' => 'Larjoe',
            'phone_number' => '+310612345678',
            'citizen_service_number' => '987654321',
            'started_service_on' => Date::now(),
            'annual_leave_days' => 30,
        ]);
        $employeeData->user()->associate($employee);
        $employeeData->save();

        $managerData = $employeeData->replicate();
        $managerData->first_name = 'Man';
        $managerData->last_name = 'Ager';
        $managerData->user()->associate($manager);
        $managerData->save();

        $departmentManagerData = $managerData->replicate();
        $departmentManagerData->first_name = 'Afd';
        $departmentManagerData->last_name = 'Eling';
        $departmentManagerData->user()->associate($departmentManager);
        $departmentManagerData->save();

        $officeManagerData = $departmentManagerData->replicate();
        $officeManagerData->first_name = 'Kan';
        $officeManagerData->last_name = 'Toor';
        $officeManagerData->user()->associate($officeManager);
        $officeManagerData->save();

        $administratorData = $officeManagerData->replicate();
        $administratorData->first_name = 'Admin';
        $administratorData->last_name = 'Istrator';
        $administratorData->user()->associate($administrator);
        $administratorData->save();

    }
}
