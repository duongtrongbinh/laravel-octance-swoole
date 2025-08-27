<?php

namespace App\Http\Requests;

use App\Helpers\ResponseHelper;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Response;

class FormRequest extends \Illuminate\Foundation\Http\FormRequest
{
    protected function failedValidation(Validator $validator)
    {
        if ($this->expectsJson()) {
            $errors = (new ValidationException($validator))->errors();

            throw new HttpResponseException(
                ResponseHelper::error(
                    message: collect($errors)->flatten()->first(),
                    code: Response::HTTP_UNPROCESSABLE_ENTITY,
                )
            );
        }

        parent::failedValidation($validator);
    }
}