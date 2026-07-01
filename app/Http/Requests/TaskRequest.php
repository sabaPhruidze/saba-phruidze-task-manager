<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class TaskRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'task_name_eng' => ['required', 'string', 'min:3',  'regex:/^[A-Za-z0-9\s[:punct:]]+$/u'],
            'task_name_geo' => ['string', 'required', 'min:3', 'regex:/^[ა-ჰ0-9\s[:punct:]]+$/u'],
            'description_eng' => ['required', 'string', 'min:3', 'regex:/^[A-Za-z0-9\s[:punct:]]+$/u'],
            'description_geo' => ['required', 'string', 'min:3',  'regex:/^[ა-ჰ0-9\s[:punct:]]+$/u'],
            'due_date' => ['required', 'date'],
        ];
    }
}
