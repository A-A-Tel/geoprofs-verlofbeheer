<?php

namespace App\Http\Requests;

use App\LeaveWindow;
use App\Models\LeaveType;
use App\RoleLevel;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LeaveCreateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $type = LeaveType::find($this->input('type_id'));

        return [
            'type_id' => ['required', 'exists:leave_types,id'],
            'reason' => ['required', 'string', 'min:1', 'max:1024'],
            'start_on' => [
                Rule::prohibitedIf($type?->window === LeaveWindow::CurrentDay),
                Rule::requiredIf($type?->window !== LeaveWindow::CurrentDay),
                'date',
                'after_or_equal:today'
            ],
            'end_on' => [
                Rule::prohibitedIf($type?->window !== LeaveWindow::MultiDay),
                'nullable',
                'date',
                'after_or_equal:start_on'
            ],
        ];
    }
}
