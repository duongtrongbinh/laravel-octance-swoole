<?php

namespace App\Http\Requests\Auth;

use App\Constants\RegexConstants;
use App\Http\Requests\FormRequest;

class RegisterRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => [
                'required',
                'string',
                'min:8',
                'regex:' . RegexConstants::PASSWORD_LOWERCASE,
                'regex:' . RegexConstants::PASSWORD_UPPERCASE,
                'regex:' . RegexConstants::PASSWORD_NUMBER,
                'regex:' . RegexConstants::PASSWORD_SPECIAL,
                'confirmed',
            ],
            'password_confirmation' => ['required', 'string', 'min:8']
        ];
    }
}
