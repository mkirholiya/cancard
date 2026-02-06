<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ServiceSupportRequest extends FormRequest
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
        return [
            'fullname' => 'required',
            'company_name' => 'required|string',
            'address' => 'required|string',
            'product_name' => 'required|string',
            'product_type' => 'required|string',
            'service_type' => 'required|in:Remote,Onsite',
            'issue' => 'required|string',
            'message' => 'nullable|max:500',
            'email' => 'required|email',
            'phoneno' => 'nullable|numeric',
            'product_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'g-recaptcha-response' => 'required',
            'acceptance' => 'required',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'fullname.required' => 'Please enter your full name',
            'company_name.required' => 'Please enter your company name',
            'address.required' => 'Please enter your service location address',
            'product_name.required' => 'Please enter product name',
            'product_type.required' => 'Please enter product type',
            'service_type.required' => 'Please select service type',
            'service_type.in' => 'Please select a valid service type',
            'issue.required' => 'Please describe the issue',
            'message.max' => 'Message must not exceed 500 characters',
            'product_image.image' => 'Product image must be a valid image file',
            'product_image.mimes' => 'Product image must be a file of type: jpeg, png, jpg, webp',
            'product_image.max' => 'Product image may not be greater than 2MB',
            'g-recaptcha-response.required' => 'Please verify you are not a robot',
            'acceptance.required' => 'Please agree to the Terms and Conditions',
        ];
    }
}
