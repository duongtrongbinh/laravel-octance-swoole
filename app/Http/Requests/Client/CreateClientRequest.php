<?php

namespace App\Http\Requests\Client;

use App\Constants\RegexConstants;
use App\Http\Requests\FormRequest;

class CreateClientRequest extends FormRequest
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
            'company' => ['required', 'string', 'max:100'],
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:clients'],
            'password' => [
                'required',
                'string',
                'min:8',
                'regex:' . RegexConstants::PASSWORD_LOWERCASE,
                'regex:' . RegexConstants::PASSWORD_UPPERCASE,
                'regex:' . RegexConstants::PASSWORD_NUMBER,
                'regex:' . RegexConstants::PASSWORD_SPECIAL
            ],
            'description' => ['nullable', 'string', 'max:50'],
        ];
    }
}
