<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class TaskRequest extends FormRequest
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
            'task_name_eng' => ['required', 'string', 'min:3', 'regex:/^[A-Za-z\s]+$/u'],
            'task_name_geo' => ['string', 'required', 'min:3', 'regex:/^[ა-ჰ\s]+$/u'],
            'description_eng' => ['required', 'string', 'min:3', 'regex:/^[A-Za-z\s]+$/u'],
            'description_geo' => ['required', 'string', 'min:3', 'regex:/^[ა-ჰ\s]+$/u'],
            'due_date' => ['required', 'date'],
        ];
    }
}
