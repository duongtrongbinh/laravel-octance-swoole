<?php

namespace App\Http\Requests\User;

use App\Constants\UserConstants;
use App\Http\Requests\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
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
            'search' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'integer', 'in:'. implode(',', UserConstants::STATUSES)],
            'created_at' => ['nullable', 'date', Rule::when($this->filled('updated_at'), 'before_or_equal:updated_at')],
            'updated_at' => ['nullable', 'date', Rule::when($this->filled('created_at'), 'after_or_equal:created_at')],
            'role' => ['nullable', 'string', 'in:' . implode(',', UserConstants::ROLES)],
            'project_id' => ['nullable', 'integer'],
            'per_page' => ['nullable', 'integer', 'min:1'],
            'page' => ['nullable', 'integer', 'min:1']
        ];
    }
}
