<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreWorkLogRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'task_id' => [
                'required',
                'exists:tasks,id'
            ],
            'description' => [
                'required',
                'string'
            ],
            'hours_worked' => [
                'required',
                'numeric',
                'min:0.5'
            ],
            'attachment' => [
                'nullable',
                'file',
                'mimes:jpg,png,pdf,doc,docx',
                'max:5120'
            ]
        ];
    }
}
