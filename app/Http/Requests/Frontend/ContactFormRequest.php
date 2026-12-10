<?php

namespace App\Http\Requests\Frontend;

use Illuminate\Foundation\Http\FormRequest;
use App\Rules\Frontend\RecaptchaRule;

class ContactFormRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        if ($this->has('email')) {
            $this->merge([
                'email' => strtolower(trim($this->input('email'))),
            ]);
        }
    }

    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $rules = [
            'fullname'  => ['required', 'string', 'min:3', 'max:255'],
            'company'   => ['nullable', 'string', 'max:255'],
            'email'     => ['required', 'email', 'not_disposable'],
            'phoneno'   => ['required', 'string', 'min:8', 'max:20'],
            'message'   => ['required', 'string', 'max:2000'],
        ];

        if (!in_array(request()->getHost(), ['localhost', '127.0.0.1'], true)) {
            $rules['g-recaptcha-response'] = ['required', new RecaptchaRule()];
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'fullname.required' => 'Name is required field.',
            'fullname.string' => 'Name must be a string.',
            'fullname.min' => 'Name must be at least 3 characters.',
            'fullname.max' => 'Max 255 characters allowed.',

            'company.string' => 'Company must be a string.',
            'company.max' => 'Max 255 characters allowed.',

            'email.required' => 'Email is required field.',
            'email.email' => 'Please provide valid email',

            'phoneno.required' => 'Phone number is required field.',
            'phoneno.string' => 'Phone number must be a string.',
            'phoneno.min' => 'Phone number must be at least 8 characters.',
            'phoneno.max' => 'Phone number must be less than 20 characters.',

            'message.required' => 'Message is required field.',
            'message.string' => 'Message must be a string.',
            'message.max' => 'Max 2000 characters allowed.',

            'g-recaptcha-response.required' => 'ReCAPTCHA is required field.',
            'g-recaptcha-response.recaptcha' => 'ReCAPTCHA verification failed.',
        ];
    }
}
