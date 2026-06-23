<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ProfileRequest extends FormRequest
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
            'current_password' => ['required','current_password'],
            'new_password' => ['required','min:4'],
            'retype_new_password' => ['required','same:new_password'],
            'upload_profile' => ['nullable','image'],
            'upload_cover' => ['nullable','image'],
        ];
    }
}
