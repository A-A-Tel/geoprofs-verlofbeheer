<?php

namespace App\Http\Requests;

use App\LeaveWindow;
use App\RoleLevel;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateLeaveTypeRequest extends FormRequest
{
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

    protected function prepareForValidation(): void
    {
        $this->merge([
            'uses_leave_days' => $this->boolean('uses_leave_days'),
        ]);
    }
}
