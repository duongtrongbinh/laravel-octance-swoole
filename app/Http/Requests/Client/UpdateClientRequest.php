<?php

namespace App\Http\Requests\Client;

use App\Constants\ClientConstants;
use App\Http\Requests\FormRequest;
use Illuminate\Validation\Rule;

class UpdateClientRequest extends FormRequest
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
            'company' => ['sometimes', 'required', 'string', 'max:255'],
            'first_name' => ['sometimes', 'required', 'string', 'max:255'],
            'last_name' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => [
                'sometimes',
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('clients', 'email')->ignore($this->client->id),
            ],
            'password' => ['nullable', 'string', 'min:8'],
            'status' => ['nullable', 'integer', 'in:' . implode(',', ClientConstants::STATUSES)],
            'description' => ['nullable', 'string', 'max:50']
        ];
    }
}
