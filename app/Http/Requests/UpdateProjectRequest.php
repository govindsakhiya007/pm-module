<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateProjectRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check()
            && in_array(
                auth()->user()->role,
                ['admin', 'manager']
            );
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'project_name' => [
                'sometimes',
                'string',
                'max:255'
            ],
            'description' => [
                'sometimes',
                'nullable',
                'string'
            ],
            'start_date' => [
                'sometimes',
                'nullable',
                'date',
                'after_or_equal:today'
            ],
            'end_date' => [
                'sometimes',
                'nullable',
                'date',
                'after_or_equal:start_date'
            ],
            'user_ids' => [
                'sometimes',
                'nullable',
                'array'
            ],
            'user_ids.*' => [
                'exists:users,id'
            ]
        ];
    }

    public function messages()
    {
        return [
            'project_name.required' =>
                'Project name is required',
            'status.in' =>
                'Invalid project status',
            'end_date.after_or_equal' =>
                'The end date must be a date after or equal to start date.'
        ];
    }
}
