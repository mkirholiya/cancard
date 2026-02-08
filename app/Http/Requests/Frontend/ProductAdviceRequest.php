<?php

namespace App\Http\Requests\Frontend;

use App\Rules\Frontend\RecaptchaRule;
use Illuminate\Foundation\Http\FormRequest;

class ProductAdviceRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $loggedIn = auth('web')->check();

        $rules = [
            'name' => ['required', 'string', 'min:3', 'max:255'],
            'phone_number' => ['nullable', 'string', 'min:10', 'max:20'],
            'company_name' => ['nullable', 'string', 'min:2', 'max:255'],
            'business_name' => ['nullable', 'string', 'min:2', 'max:255'],
            'mobile_otp' => ['nullable', 'string', 'size:4'],
            'image' => ['nullable', 'image', 'mimes:jpg,png,webp', 'max:2048'],
            'message' => ['required', 'string', 'min:3', 'max:500'],
            'g-recaptcha-response-2' => ['required', new RecaptchaRule()],
        ];

        // Only require email + otp when NOT logged in
        if (!$loggedIn) {
            $rules['email'] = ['required', 'email'];
            $rules['otp'] = ['required', 'numeric', 'digits:4'];
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'name.required' => 'Name is required field',
            'name.string' => 'Name must be a string',
            'name.min' => 'Name must be at least 3 characters',
            'name.max' => 'Name must not be more than 255 characters',

            'company_name.required' => 'Company name is required',
            'company_name.string' => 'Company name must be a string',
            'company_name.min' => 'Company name must be at least 2 characters',
            'company_name.max' => 'Company name must not be more than 255 characters',

            'business_name.required' => 'Business name is required',
            'business_name.string' => 'Business name must be a string',
            'business_name.min' => 'Business name must be at least 2 characters',
            'business_name.max' => 'Business name must not be more than 255 characters',

            'phone_number.required' => 'Phone number is required',
            'phone_number.string' => 'Invalid phone number format',
            'phone_number.min' => 'Phone number must be at least 10 digits',
            'phone_number.max' => 'Phone number must not be more than 20 digits',

            'mobile_otp.required' => 'Mobile OTP is required',
            'mobile_otp.size' => 'OTP must be 4 digits',

            'email.required' => 'Email is required field',
            'email.email' => 'Invalid email format',

            'otp.required' => 'Email OTP is required',
            'otp.numeric' => 'Email OTP must be a number',
            'otp.digits' => 'Email OTP must be 4 digits',

            'image.image' => 'Invalid image file',

            'message.required' => 'Message is required field',
            'message.string' => 'Message must be a string',
            'message.min' => 'Message must be at least 3 characters',
            'message.max' => 'Message must not be more than 500 characters',
            'g-recaptcha-response-2.required' => 'Captcha is required field',
            'g-recaptcha-response-2.captcha' => 'Captcha is invalid',
        ];
    }
}
