<?php

namespace App\Http\Requests\Frontend;

use Illuminate\Foundation\Http\FormRequest;
use App\Rules\Frontend\RecaptchaRule;

class RuralHealthDemoRequest extends FormRequest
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
            'full_name'   => ['required', 'string', 'min:3', 'max:255'],
            'company_org' => ['required', 'string', 'min:3', 'max:255'],
            'work_email'  => ['required', 'email', 'max:255', 'regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/'],
            'phone_no'    => ['required', 'string', 'min:8', 'max:18', 'regex:/^[0-9+\-\s()]*$/'],
            'org_needs'   => ['required', 'string', 'max:2000'],
        ];

        if (!in_array(request()->getHost(), ['localhost', '127.0.0.1'], true)) {
            $rules['g-recaptcha-response'] = ['required', new RecaptchaRule()];
        }

        return $rules;
    }

    /**
     * Get the custom messages for validator errors.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'full_name.required'   => 'Please enter your full name.',
            'full_name.string'     => 'Full name must be a string.',
            'full_name.min'        => 'Full name must be at least 3 characters.',
            'full_name.max'        => 'Full name cannot exceed 255 characters.',
            
            'company_org.required' => 'Please enter your practice name.',
            'company_org.string'   => 'Practice name must be a string.',
            'company_org.min'      => 'Practice name must be at least 3 characters.',
            'company_org.max'      => 'Practice name cannot exceed 255 characters.',
            
            'work_email.required'  => 'Please enter your business email.',
            'work_email.email'     => 'Please enter a valid email address.',
            'work_email.regex'     => 'Please enter a valid email address (e.g. name@domain.com).',
            'work_email.max'       => 'Business email cannot exceed 255 characters.',
            
            'phone_no.required'    => 'Please enter your phone number.',
            'phone_no.string'      => 'Phone number must be a string.',
            'phone_no.min'         => 'Phone number must be at least 8 characters.',
            'phone_no.max'         => 'Phone number cannot exceed 18 characters.',
            'phone_no.regex'       => 'Phone number cannot contain alphabetic characters.',
            
            'org_needs.required'   => 'Please tell us how we can help you.',
            'org_needs.string'     => 'Message must be a string.',
            'org_needs.max'        => 'Message cannot exceed 2000 characters.',
            
            'g-recaptcha-response.required' => 'Please verify you are not a robot.',
        ];
    }
}
