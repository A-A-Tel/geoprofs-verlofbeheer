<?php

namespace App\Http\Requests;

use App\LeaveWindow;
use App\RoleLevel;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LeaveTypeUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $user = auth()->user();
        if (! $user) {
            return false;
        }

        return $user->role_id === RoleLevel::Administrator;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'sometimes|unique:leave_types,name|min:1|max:32',
            'uses_leave_days' => 'sometimes|boolean',
            'window' => [
                'sometimes',
                Rule::enum(LeaveWindow::class)
            ],
        ];
    }
}
