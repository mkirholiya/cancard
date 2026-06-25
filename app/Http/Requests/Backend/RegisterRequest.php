<?php

namespace App\Http\Requests\Backend;

use App\Rules\ZipCodeRule;
use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    protected function passedValidation()
    {
        $cleanPhone = preg_replace('/[^0-9]/', '', $this->phoneno);
        $this->merge([
            'phoneno' => $cleanPhone,
        ]);
    }

    public function rules(): array
    {
        return [
            'account_type' => ['required'],
            'posttitle' => ['required', 'string', 'min:3', 'max:255'],

            'username' => [
                'required',
                'string',
                'min:3',
                'max:255',
                'regex:/^[a-zA-Z0-9_]+$/',
                'unique:users,username',
            ],
            'phoneno' => [
                'required',
                function ($attribute, $value, $fail) {
                    // For UAE format (5-XXX-XXXX), we need to handle it specially
                    if (preg_match('/^5-\d{3}-\d{4}$/', $value)) {
                        // UAE format - 8 digits total (5 + 3 + 4 - 4 hyphens)
                        return;
                    }

                    // For other formats, check for 10-11 digits
                    $digits = preg_replace('/[^0-9]/', '', $value);
                    $digitCount = strlen($digits);

                    if ($digitCount < 9 || $digitCount > 11) {
                        $fail('The phone number must be between 9 and 11 digits.');
                    }
                },
            ],
            'company' => ['required'],
            'email' => [
                'required',
                'email',
                'regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/',
                function ($attribute, $value, $fail) {
                    $domain = substr(strrchr($value, "@"), 1);
                    $blockedDomains = [
                        'mailinator.com', 'yopmail.com', '10minutemail.com', 'tempmail.org',
                        'guerrillamail.com', 'maildrop.cc', 'throwaway.email', 'temp-mail.org',
                        'mailnesia.com', 'mailcatch.com', 'dispostable.com', 'mailnull.com',
                        'spamgourmet.com', 'trashmail.com', 'tempmailaddress.com', 'yopmail.fr',
                        'coolmail.com', 'mailinator.net', 'mailinator.org', 'mailinator.info',
                        'yopmail.net', 'yopmail.org', 'jetable.org', 'spambog.com'
                    ];

                    foreach ($blockedDomains as $blockedDomain) {
                        if (str_ends_with(strtolower($domain), strtolower($blockedDomain))) {
                            $fail('Disposable email addresses are not allowed.');
                            return;
                        }
                    }
                },
                'max:255',
                'unique:users,email',
            ],
            'password' => [
                'required',
                'confirmed',
                'min:10',
                'regex:/^(?=.*[A-Z])(?=.*[0-9])(?=.*[@$!%*#?&]).+$/',
            ],
            'industry_type' => ['nullable', 'array'],
            'industry_type.*' => ['nullable', 'exists:applications,id'],
            'bill_firstname'  => ['required', 'string', 'min:3', 'max:255'],
            'bill_lastname'   => ['required', 'string', 'min:3', 'max:255'],
            'bill_address1'   => ['required', 'string', 'min:3', 'max:255'],
            'bill_address2'   => ['nullable'],
            'bill_city'       => ['required'],
            'bill_country'    => ['required'],
            'bill_state'      => ['required'],
            'bill_zipcode'    => ['required', new ZipCodeRule($this->bill_country)],
            'ship_address1'   => ['required_unless:same_as_billing,1'],
            'ship_address2'   => ['nullable'],
            'ship_city'       => ['required_unless:same_as_billing,1'],
            'ship_state'      => ['required_unless:same_as_billing,1'],
            'ship_country'    => ['required_unless:same_as_billing,1'],
            'ship_zipcode'    => [ 'required_unless:same_as_billing,1', 'nullable', new ZipCodeRule($this->ship_country), ],
            'terms_check'     => ['required'],
            'marketing_check' => ['nullable'],
            'g-recaptcha-response' => in_array(request()->getHost(), ['localhost', '127.0.0.1']) ? ['nullable'] : ['required'],
            'email_otp' => [
                'required',
                'string',
                'size:4',
                function ($attribute, $value, $fail) {
                    try {
                        $otpService = app(\App\Services\OtpService::class);
                        $otpService->verify($this->email ?? '', $value, 'email');
                    } catch (\Exception $e) {
                        $fail($e->getMessage());
                    }
                }
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'account_type.required' => 'The account type field is required.',
            'account_type.in' => 'Invalid account type.',

            'posttitle.required' => 'Company Role field is required.',
            'posttitle.min' => 'Company Role must be at least 3 characters.',
            'posttitle.max' => 'Company Role may not be greater than 255 characters.',

            'username.required' => 'The username field is required.',
            'username.min' => 'The username must be at least 3 characters.',
            'username.max' => 'The username may not be greater than 255 characters.',
            'username.regex' => 'The username can only contain letters, numbers, and underscores.',
            'username.unique' => 'The username is already taken.',

            'phoneno.required' => 'The phone number field is required.',
            'phoneno.integer' => 'The phone number not valid.',

            'company.required' => 'The company field is required.',

            'email.required' => 'The email field is required.',
            'email.email' => 'The email must be a valid email address.',
            'email.regex' => 'The email must be a valid email address.',
            'email.max' => 'The email may not be greater than 255 characters.',
            'email.unique' => 'The email is already taken.',

            'password.required' => 'The password field is required.',
            'password.confirmed' => 'The password confirmation does not match.',
            'password.min' => 'The password must be at least 10 characters.',
            'password.regex' => 'The password must contain at least one uppercase letter, one number, and one special character.',

            'industry_type.required' => 'The application field is required.',
            'industry_type.array' => 'The application field must be an array.',
            'industry_type.min' => 'Please select at least one application.',
            'industry_type.*.exists' => 'Selected application is invalid.',
            'bill_address1.required' => 'The address field is required.',
            'bill_zipcode.required' => 'The zipcode field is required.',
            'bill_country.required' => 'The country field is required.',
            'g-recaptcha-response.required' => 'Please complete the reCAPTCHA verification.',
            'g-recaptcha-response.captcha' => 'reCAPTCHA verification failed. Please try again.',

            'bill_firstname.required' => 'Firstname field is required.',
            'bill_firstname.string' => 'Firstname must be a string.',
            'bill_firstname.min' => 'Firstname must be at least 3 characters.',
            'bill_firstname.max' => 'Firstname may not be greater than 255 characters.',

            'bill_lastname.required' => 'Lastname field is required.',
            'bill_lastname.string' => 'Lastname must be a string.',
            'bill_lastname.min' => 'Lastname must be at least 3 characters.',
            'bill_lastname.max' => 'Lastname may not be greater than 255 characters.',
            'bill_state.required' => 'The province field is required.',
            'bill_city.required' => 'The city field is required.',

            'ship_address1.required_unless' => 'The shipping address field is required.',
            'ship_zipcode.required_unless' => 'The shipping zipcode field is required.',
            'ship_country.required_unless' => 'The shipping country field is required.',
            'ship_state.required_unless' => 'The shipping province field is required.',
            'ship_city.required_unless' => 'The shipping city field is required.',

            'terms_check.required' => 'You must agree to the terms and conditions.',
            'email_otp.required' => 'The email OTP field is required.',
            'email_otp.size' => 'The email OTP must be 4 digits.',

            // 'g-recaptcha-response.captcha' => 'Captcha verification failed. Please try again.',

        ];
    }
}
