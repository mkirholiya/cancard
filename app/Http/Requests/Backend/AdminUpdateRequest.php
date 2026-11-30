<?php

namespace App\Http\Requests\Backend;

use Illuminate\Foundation\Http\FormRequest;

class AdminUpdateRequest extends FormRequest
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
            'name' => 'required|string|min:3|max:255',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:admins,email,' . $this->admin->id,
                'regex:/^[A-Za-z0-9._%+-]+@cancard\.com$/i',
            ],
            'password' => 'nullable|string|min:8|confirmed|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*#?&])[A-Za-z\d@$!%*#?&]{8,}$/',
            'status' => 'required|in:Active,Inactive',
            'salesperson_code' => 'nullable|string|max:50',
        ];

        // Only require roles if the user is a superadmin and roles are being updated
        if (auth('admin')->user() && auth('admin')->user()->hasRole('superadmin') && $this->has('roles')) {
            $rules['roles'] = 'required|array';
            $rules['roles.*'] = 'exists:roles,id';
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'name.required' => 'Name is required',
            'name.min' => 'Name must be at least 3 characters long',
            'name.max' => 'Name must be at most 255 characters long',
            'email.required' => 'Email is required',
            'email.email' => 'Email must be a valid email address',
            'email.unique' => 'Email already exists',
            'email.string' => 'Email must be a string',
            'email.max' => 'Email must be at most 255 characters long',
            'email.regex' => 'Admin email must be an authorized company email address (@cancard.com)',
            'password.required' => 'Password is required',
            'password.regex' => 'Password must contain at least one uppercase letter, one lowercase letter, one number, and one special character',
            'password.min' => 'Password must be at least 8 characters long',
            'password.confirmed' => 'Password confirmation does not match',
            'roles.required' => 'At least one role is required',
            'roles.array' => 'Roles must be an array',
            'roles.*.exists' => 'Invalid role selected',
            'status.required' => 'Status is required',
            'status.in' => 'Invalid status selected',
        ];
    }
}
