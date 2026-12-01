<?php

namespace App\Http\Requests\Backend;

use Illuminate\Foundation\Http\FormRequest;

class CustomerRequest extends FormRequest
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
        $customerId = $this->route('id') ?: $this->input('id') ?: $this->input('cid');

        return [
            'name'               => $customerId ? 'nullable|string|max:255' : 'required|string|max:255',
            'email'              => 'required|email|max:255|unique:users,email,' . ($customerId ? $customerId . ',id' : 'NULL,id'),
            'status'             => 'required',
            'new_password'       => 'nullable|min:6|confirmed',
            'discount'           => 'nullable|numeric|min:0|max:100',
            'send_welcome_email' => 'nullable|boolean',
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
            'name.required'          => 'Please enter customer name.',
            'email.required'         => 'Please enter customer email.',
            'email.email'            => 'Please enter a valid email address.',
            'email.unique'           => 'This email is already registered.',
            'status.required'        => 'Please select customer status.',
            'new_password.min'       => 'Password must be at least 6 characters.',
            'new_password.confirmed' => 'Password confirmation does not match.',
            'discount.numeric'       => 'Discount must be a valid number.',
            'discount.min'           => 'Discount cannot be negative.',
            'discount.max'           => 'Discount cannot exceed 100%.',
        ];
    }
}
