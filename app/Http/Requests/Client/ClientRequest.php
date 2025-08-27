<?php

namespace App\Http\Requests\Client;

use App\Constants\ClientConstants;
use App\Http\Requests\FormRequest;
use Illuminate\Validation\Rule;

class ClientRequest extends FormRequest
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
            'search' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'integer', 'in:'. implode(',', ClientConstants::STATUSES)],
            'created_at' => ['nullable', 'date', Rule::when($this->filled('updated_at'), 'before_or_equal:updated_at')],
            'updated_at' => ['nullable', 'date', Rule::when($this->filled('created_at'), 'after_or_equal:created_at')],
            'per_page' => ['nullable', 'integer', 'min:1'],
            'page' => ['nullable', 'integer', 'min:1']
        ];
    }
}
