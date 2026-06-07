<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateTaskRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'project_id' => [
                'sometimes',
                'exists:projects,id'
            ],
            'task_name' => [
                'sometimes',
                'string',
                'max:255'
            ],
            'description' => [
                'sometimes',
                'nullable',
                'string'
            ],
            'assigned_to' => [
                'nullable'
            ],
            'start_date' => [
                'sometimes',
                'date',
                'after_or_equal:today'
            ],
            'end_date' => [
                'sometimes',
                'date',
                'after_or_equal:start_date'
            ]
        ];
    }
}
