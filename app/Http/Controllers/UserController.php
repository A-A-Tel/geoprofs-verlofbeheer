<?php

namespace App\Http\Controllers;

use App\Action;
use App\Http\Requests\UserCreateRequest;
use App\Http\Requests\UserUpdateRequest;
use App\Models\Department;
use App\Models\User;
use App\Models\UserData;
use App\Models\UserSetting;
use App\RoleLevel;
use App\StaticDepartments;
use App\Status;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        if ($user == null || ! $user->hasRoleLevel(RoleLevel::OfficeManager)) {
            return redirect()->route('dashboard');
        }

        $users = User::with('data')->get();

        return inertia('user/index', ['users' => $users]);
    }

    public function show(User $user)
    {
        return response(status: 405);
    }

    public function create()
    {
        $users = User::with(['department', 'role', 'data'])->get()->toArray();
        $departments = Department::all()->toArray();

        return inertia('user/create', ['users' => $users, 'departments' => $departments]);
    }

    public function store(UserCreateRequest $request)
    {
        $user = $request->user();
        if ($user == null || ! $user->hasRoleLevel(RoleLevel::OfficeManager)) {
            return redirect()->route('dashboard');
        }
        $data = $this->validateUserRequest($request);

        if ($data instanceof RedirectResponse) {
            return $data;
        }

        $user = new User($data);
        $user->role()->associate($data['role_id']);
        $user->department()->associate($data['department_id']);
        if ($this->checkArrKeyIfSet($data, 'supervisor_id')) {
            $user->supervisor()->associate($data['supervisor_id']);
        }
        $user->save();

        $userSetting = new UserSetting($data);
        $userSetting->user()->associate($user);
        $userSetting->save();

        $userData = new UserData($data);
        $userData->user()->associate($user);
        $userData->save();

        return operation_redirect(
            'users.index',
            Status::Success,
            Action::Store,
            [
                "password" => "changed"
            ]
        );
    }

    public function edit(int $id)
    {
        $user = User::with(['department', 'role', 'data'])->findOrFail($id);
        $users = User::with(['department', 'role', 'data'])->get()->toArray();
        $departments = Department::all()->toArray();

        return inertia('user/edit', ['user' => $user, 'users' => $users, 'departments' => $departments]);
    }

    public function update(UserUpdateRequest $request, User $user)
    {
        $userData = $user->data;

        $data = $this->validateUserRequest($request);

        if ($data instanceof RedirectResponse) {
            return $data;
        }
        if (! $this->checkArrKeyIfSet($data, 'citizen_service_number')) {
            $data['citizen_service_number'] = $userData->citizen_service_number;
        }

        $user->update($data);

        if (array_key_exists('role_id', $data)) {
            $user->role()->associate($data['role_id']);
        }

        if (array_key_exists('department_id', $data)) {
            $user->department()->associate($data['department_id']);
        }

        if (array_key_exists('supervisor_id', $data)) {
            $user->supervisor()->associate($data['supervisor_id']);
        }

        $user->save();

        $userData->update($data);
        $userData->user()->associate($user);
        $userData->save();

        return operation_redirect(
            'users.index',
            Status::Success,
            Action::Update,
            [
                "password" => isset($data['password']) ? "changed" : "unchanged"
            ]
        );
    }

    public function destroy(User $user)
    {
        $user->delete();

        return operation_redirect(
            'users.index',
            Status::Success,
            Action::Destroy
        );
    }

    private function validateUserRequest(FormRequest $request): array
    {
        $data = $request->validated();

        $specialRoles = [
            RoleLevel::Administrator->value => [
                'department' => StaticDepartments::Ict->value,
                'message' => 'Administratoren mogen alleen worden aangemaakt in de ICT-afdeling',
            ],
            RoleLevel::OfficeManager->value => [
                'department' => StaticDepartments::Office->value,
                'message' => 'Kantoormanagers mogen alleen worden aangemaakt in de Office-afdeling',
            ],
        ];

        $roleId = $data['role_id'] ?? null;
        $departmentId = $data['department_id'] ?? null;

        // Handle special roles.
        if (isset($specialRoles[$roleId])) {
            $requiredDepartment = $specialRoles[$roleId]['department'];

            if (
                isset($departmentId) &&
                $departmentId != $requiredDepartment
            ) {
                throw ValidationException::withMessages([
                    'role_id' => $specialRoles[$roleId]['message'],
                ]);
            }

            $data['department_id'] = $requiredDepartment;
            $data['supervisor_id'] = null;

            return $data;
        }

        // Regular roles cannot belong to static departments.
        $restrictedDepartments = [
            StaticDepartments::Ict->value,
            StaticDepartments::Office->value,
        ];

        if (in_array($departmentId, $restrictedDepartments)) {
            throw ValidationException::withMessages([
                'role_id' => 'Deze afdeling is gereserveerd voor een specifieke functie.',
            ]);
        }

        // Employees require a supervisor.
        if (
            $roleId == RoleLevel::Employee->value &&
            empty($data['supervisor_id'])
        ) {
            throw ValidationException::withMessages([
                'role_id' => 'Medewerkers hebben een supervisor nodig',
            ]);
        }

        // Managers automatically receive their department manager as supervisor.
        if ($roleId == RoleLevel::Manager->value) {
            $departmentManager = Department::findOrFail($departmentId)->getManager();

            if ($departmentManager === null) {
                throw ValidationException::withMessages([
                    'department_id' => 'Deze afdeling heeft nog geen leider, wijs er eerst eentje toe.',
                ]);
            }

            $data['supervisor_id'] = $departmentManager->id;
        }

        return $data;
    }
    private function compareArrKeyIfSet(array $array, string $key, mixed $comparable): bool
    {
        if (! array_key_exists($key, $array)) {
            return false;
        }

        return $array[$key] === $comparable;
    }

    private function checkArrKeyIfSet(array $array, string $key): bool
    {
        if (! array_key_exists($key, $array)) {
            return false;
        }

        return $array[$key] == true;
    }
}
