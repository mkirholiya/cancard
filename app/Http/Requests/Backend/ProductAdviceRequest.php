<?php

namespace App\Http\Requests\Backend;

use Illuminate\Foundation\Http\FormRequest;

class ProductAdviceRequest extends FormRequest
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
            'name' => ['required', 'string','min:3', 'max:255'],
            'phone_number' => ['nullable', 'string','min:10', 'max:20'],
            'company_name' => ['nullable', 'string','min:3', 'max:255'],
            'business_name' => ['nullable', 'string','min:3', 'max:255'],
            'email' => ['required', 'email'],
            'image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,gif,webp', 'max:2048'],
            'product_url' => ['nullable', 'url'],
            'message' => ['required', 'string','min:3', 'max:500'],
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Name is required field',
            'name.string' => 'Name must be a string',
            'name.min' => 'Name must be at least 3 characters',
            'name.max' => 'Name must not be more than 255 characters',
            'email.required' => 'Email is required field',
            'email.email' => 'Invalid email format',
            'phone_number.string' => 'Phone number must be a string',
            'phone_number.min' => 'Phone number must be at least 10 digits',
            'phone_number.max' => 'Phone number must not be more than 20 digits',
            'image.file' => 'Invalid file type',
            'image.mimes' => 'Image must be a file of type: jpg, jpeg, png, gif, webp',
            'image.max' => 'Image size must not be more than 2MB',
            'product_url.url' => 'Invalid product URL format',
            'message.required' => 'Message is required field',
            'message.string' => 'Message must be a string',
            'message.min' => 'Message must be at least 3 characters',
            'message.max' => 'Message must not be more than 500 characters',
        ];
    }
}
