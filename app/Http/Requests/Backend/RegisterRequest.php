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

    protected function prepareForValidation()
    {
        $isSkipped = $this->boolean('skip_step_3') || $this->input('skip_step_3') == '1' || $this->input('skip_step_3') === true;

        if ($this->has('fullname') || $this->has('name')) {
            $fullName = trim((string)$this->input('fullname', $this->input('name', '')));
            if ($fullName !== '') {
                $parts = explode(' ', $fullName, 2);
                $firstName = isset($parts[0]) ? trim($parts[0]) : '';
                $lastName = (isset($parts[1]) && trim($parts[1]) !== '') ? trim($parts[1]) : $firstName;
                $this->merge([
                    'bill_firstname' => $this->input('bill_firstname', $firstName),
                    'bill_lastname'  => $this->input('bill_lastname', $lastName),
                    'name'           => $fullName,
                ]);
            }
        }

        if ($isSkipped) {
            $this->merge([
                'terms_check' => 1,
            ]);
        }

        if (!$this->filled('account_type')) {
            $this->merge([
                'account_type' => '2',
            ]);
        }
    }

    protected function passedValidation()
    {
        if ($this->filled('phoneno')) {
            $cleanPhone = preg_replace('/[^0-9]/', '', (string)$this->phoneno);
            $this->merge([
                'phoneno' => $cleanPhone,
            ]);
        }
    }

    public function rules(): array
    {
        $isSkipped = $this->boolean('skip_step_3') || $this->input('skip_step_3') == '1' || $this->input('skip_step_3') === true;

        $rules = [
            'company' => ['required', 'string', 'min:1', 'max:255'],
            'account_type' => ['nullable'],
            'email' => [
                'required',
                'email',
                'not_disposable',
                'regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/',
                'max:255',
                'unique:users,email',
            ],
            'password' => [
                'required',
                'confirmed',
                'min:10',
                'regex:/^(?=.*[A-Z])(?=.*[0-9])(?=.*[@$!%*#?&]).+$/',
            ],
            'bill_firstname'  => ['required', 'string', 'min:1', 'max:255'],
            'bill_lastname'   => ['nullable', 'string', 'max:255'],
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
            'marketing_check' => ['nullable'],
            'g-recaptcha-response' => in_array(request()->getHost(), ['localhost', '127.0.0.1']) ? ['nullable'] : ['required'],
        ];

        if ($isSkipped) {
            $rules['posttitle'] = ['nullable', 'string', 'max:255'];
            $rules['phoneno'] = ['nullable'];
            $rules['terms_check'] = ['nullable'];
            $rules['industry_type'] = ['nullable', 'array'];
            $rules['industry_type.*'] = ['nullable', 'exists:applications,id'];
        } else {
            $rules['posttitle'] = ['required', 'string', 'min:2', 'max:255'];
            $rules['terms_check'] = ['required'];
            $rules['industry_type'] = ['nullable', 'array'];
            $rules['industry_type.*'] = ['nullable', 'exists:applications,id'];
            $rules['phoneno'] = [
                'nullable',
                function ($attribute, $value, $fail) {
                    if (empty($value)) {
                        return;
                    }
                    if (preg_match('/^5-\d{3}-\d{4}$/', $value)) {
                        return;
                    }
                    $digits = preg_replace('/[^0-9]/', '', $value);
                    $digitCount = strlen($digits);
                    if ($digitCount < 9 || $digitCount > 11) {
                        $fail('The phone number must be between 9 and 11 digits.');
                    }
                },
            ];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'account_type.required' => 'The account type field is required.',
            'account_type.in' => 'Invalid account type.',

            'posttitle.required' => 'Company Role field is required.',
            'posttitle.min' => 'Company Role must be at least 3 characters.',
            'posttitle.max' => 'Company Role may not be greater than 255 characters.',

            'phoneno.required' => 'The phone number field is required.',
            'phoneno.integer' => 'The phone number not valid.',

            'company.required' => 'The company field is required.',

            'email.required' => 'The email field is required.',
            'email.email' => 'The email must be a valid email address.',
            'email.regex' => 'The email must be a valid email address.',
            'email.max' => 'The email may not be greater than 255 characters.',
            'email.unique' => 'Email already registered, try reset password if you forgot your password.',

            'password.required' => 'The password field is required.',
            'password.confirmed' => 'The password confirmation does not match.',
            'password.min' => 'The password must be at least 10 characters.',
            'password.regex' => 'The password must contain at least one uppercase letter, one number, and one special character.',

            'industry_type.required' => 'The application field is required.',
            'industry_type.array' => 'The application field must be an array.',
            'industry_type.min' => 'Please select at least one application.',
            'industry_type.*.exists' => 'Selected application is invalid.',
            // 'bill_address1.required' => 'The address field is required.',
            // 'bill_zipcode.required' => 'The zipcode field is required.',
            // 'bill_country.required' => 'The country field is required.',
            // 'bill_state.required' => 'The province field is required.',
            // 'bill_city.required' => 'The city field is required.',
            // 'ship_address1.required_unless' => 'The shipping address field is required.',
            // 'ship_zipcode.required_unless' => 'The shipping zipcode field is required.',
            // 'ship_country.required_unless' => 'The shipping country field is required.',
            // 'ship_state.required_unless' => 'The shipping province field is required.',
            // 'ship_city.required_unless' => 'The shipping city field is required.',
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

            'terms_check.required' => 'You must agree to the terms and conditions.',
            'email_otp.required' => 'The email OTP field is required.',
            'email_otp.size' => 'The email OTP must be 4 digits.',

            // 'g-recaptcha-response.captcha' => 'Captcha verification failed. Please try again.',

        ];
    }
}
