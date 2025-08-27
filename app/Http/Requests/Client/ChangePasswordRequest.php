<?php

namespace App\Http\Requests\Client;

use App\Constants\RegexConstants;
use App\Http\Requests\FormRequest;

class ChangePasswordRequest extends FormRequest
{
    /**
     * Determine if the client is authorized to make this request.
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
            'current_password' => ['required', 'current_password'],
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
