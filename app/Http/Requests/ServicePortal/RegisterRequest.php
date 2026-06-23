<?php

namespace App\Http\Requests\ServicePortal;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules = [
            'name' => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z\s]+$/'],
            'email' => [
                'required',
                'email',
                'not_disposable',
                'service_email_unique'
            ],
            'phone' => ['required', 'string', 'max:20', 'regex:/^[0-9]+$/'],
            'company_name' => 'required|string|max:255',
            'service_address' => 'required|string',
            'phone_updates' => 'nullable',
        ];

        $host = request()->getHost();
        if ($host !== 'localhost' && $host !== '127.0.0.1') {
            $rules['g-recaptcha-response'] = ['required', new \App\Rules\Frontend\RecaptchaRule()];
        }

        return $rules;
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'name.required' => 'Full Name is required',
            'name.regex' => 'The Full Name may only contain letters and spaces.',
            'email.required' => 'Email address is required',
            'email.email' => 'Please enter a valid email address',
            'email.not_disposable' => 'Disposable email addresses are not allowed',
            'email.service_email_unique' => 'Email already registered. Go to login.',
            'phone.required' => 'Phone number is required',
            'phone.regex' => 'The phone number must contain only numbers.',
            'phone.max' => 'The phone number may not exceed 20 digits.',
            'company_name.required' => 'Company Name is required',
            'service_address.required' => 'Service Location Address is required',
            'g-recaptcha-response.required' => 'Please complete the reCAPTCHA verification.',
        ];
    }
}
