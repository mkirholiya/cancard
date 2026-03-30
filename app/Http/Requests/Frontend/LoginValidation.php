<?php

namespace App\Http\Requests\Frontend;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class LoginValidation extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => ['required'],
            'password' => ['required'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'Email or customer ID is required.',
            'password.required' => 'Password is required.',
        ];
    }

    /**
     * Whether the storefront login request expects a JSON body (AJAX form).
     */
    public function wantsStorefrontLoginJson(): bool
    {
        return $this->ajax()
            || $this->wantsJson()
            || $this->expectsJson()
            || $this->header('X-Requested-With') === 'XMLHttpRequest';
    }

    protected function failedValidation(Validator $validator)
    {
        if ($this->wantsStorefrontLoginJson()) {
            throw new HttpResponseException(response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
            ], 422));
        }

        parent::failedValidation($validator);
    }
}
