<?php

namespace App\Http\Requests;

use App\RoleLevel;
use App\StaticDepartments;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UserUpdateRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'first_name' => 'sometimes|min:1|max:32',
            'last_name' => 'sometimes|min:1|max:32',
            'email' => [
                'sometimes',
                'email',
                Rule::unique('users', 'email')->ignore($this->route('user')),
            ],
            'phone_number' => 'sometimes|min:1|max:16',
            'citizen_service_number' => 'sometimes|min:9|max:9',
            'started_service_on' => 'sometimes|date',
            'annual_leave_days' => 'sometimes|int|min:0|max:255',
            'password' => 'sometimes',
            'role_id' => ['sometimes', Rule::enum(RoleLevel::class)],
            'supervisor_id' => 'sometimes|nullable|exists:users,id',
            'department_id' => 'sometimes|exists:departments,id',
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                $user = $this->route('user');

                $specialRoles = [
                    RoleLevel::OfficeManager->value,
                    RoleLevel::Administrator->value,
                ];

                if (
                    $this->exists('department_id') &&
                    ! $this->exists('role_id') &&
                    in_array($user->role_id, $specialRoles)
                ) {
                    $validator->errors()->add(
                        'department_id',
                        'Users with this role cannot have their department changed.'
                    );
                }

                if (
                    $this->exists('role_id') &&
                    ! $this->exists('department_id') &&
                    ! in_array((int) $this->input('role_id'), $specialRoles)
                ) {
                    $staticDepartments = array_map(
                        fn (StaticDepartments $department) => $department->value,
                        StaticDepartments::cases()
                    );

                    if (in_array($user->department_id, $staticDepartments)) {
                        $validator->errors()->add(
                            'role_id',
                            'This user must be assigned a non-static department before changing their role.'
                        );
                    }
                }
            },
        ];
    }
}
