<?php

namespace App\Http\Requests\Frontend;

use App\Rules\Frontend\RecaptchaRule;
use Illuminate\Foundation\Http\FormRequest;

class CareboothQuoteRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        if ($this->has('email')) {
            $this->merge([
                'email' => strtolower(trim((string) $this->input('email'))),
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
            'fullname'          => ['required', 'string', 'min:2', 'max:255'],
            'email'             => ['required', 'email', 'max:255'],
            'phoneno'           => ['required', 'string', 'min:8', 'max:50'],
            'organization_name' => ['required', 'string', 'max:255'],
            'organization_type' => ['required', 'string', 'max:100'],
            'state'             => ['required', 'string', 'max:100'],
            'booth_count'       => ['nullable', 'string', 'max:50'],
            'project_details'   => ['nullable', 'string', 'max:3000'],
        ];

        if (! in_array(request()->getHost(), ['localhost', '127.0.0.1'], true)) {
            $rules['g-recaptcha-response'] = ['required', new RecaptchaRule()];
        }

        return $rules;
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $email = (string) $this->input('email', '');
            if ($email === '' || $validator->errors()->has('email')) {
                return;
            }
            if (in_array(request()->getHost(), ['localhost', '127.0.0.1'], true) || app()->environment('local')) {
                return;
            }
            $domain = substr(strrchr($email, '@') ?: '', 1);
            foreach (config('disposable_emails', []) as $blockedDomain) {
                if ($domain !== '' && str_ends_with(strtolower($domain), strtolower($blockedDomain))) {
                    $validator->errors()->add('email', 'Disposable email addresses are not allowed.');
                    break;
                }
            }
        });
    }

    public function messages()
    {
        return [
            'fullname.required'          => 'Please enter your full name.',
            'fullname.min'               => 'Full name must be at least 2 characters.',
            'fullname.max'               => 'Full name cannot exceed 255 characters.',

            'email.required'             => 'Please enter your work email.',
            'email.email'                => 'Please provide a valid email address.',
            'email.max'                  => 'Email cannot exceed 255 characters.',

            'phoneno.required'           => 'Please enter your phone number.',
            'phoneno.min'                => 'Phone number must be at least 8 characters.',
            'phoneno.max'                => 'Phone number cannot exceed 50 characters.',

            'organization_name.required' => 'Please enter your organization name.',
            'organization_name.max'      => 'Organization name cannot exceed 255 characters.',

            'organization_type.required' => 'Please select an organization type.',
            'state.required'             => 'Please select your state.',

            'project_details.max'        => 'Project details cannot exceed 3000 characters.',
            'g-recaptcha-response.required' => 'Please complete the reCAPTCHA verification.',
            'g-recaptcha-response.recaptcha' => 'reCAPTCHA verification failed. Please try again.',
        ];
    }

    protected function getRedirectUrl()
    {
        return route('lp.carebooth') . '#quote';
    }
}
