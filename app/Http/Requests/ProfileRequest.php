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
            // if password has to change than new and retype new password is necessary
            'current_password' => ['required_with:new_password,retype_new_password','current_password','nullable'],
            'new_password' => ['required_with:current_password,retype_new_password','min:4','nullable'],
            'retype_new_password' => ['required_with:current_password,new_password','same:new_password','nullable'],
            'upload_profile' => ['nullable','image'],
            'upload_cover' => ['nullable','image'],
            'delete_image' => ['nullable','in:profile,cover']
        ];
    }
}
