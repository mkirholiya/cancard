<?php

namespace App\Http\Requests\Backend;

use Illuminate\Foundation\Http\FormRequest;

class RoleRequest extends FormRequest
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
        $roleId = $this->route('role') ? $this->route('role')->id : null;

        return [
            'name' => [
                'required',
                'string',
                'regex:/^[a-zA-Z\s]+$/u',
                'min:3',
                'max:255',
                'unique:roles,name,' . $roleId . ',id,guard_name,admin'
            ],
            'permissions' => 'required|array|min:1',
            'permissions.*' => 'exists:permissions,id',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'The role name is required.',
            'name.unique' => 'This role name already exists.',
            'name.regex' => 'The role name may only contain letters and spaces.',
            'name.min' => 'The role name must be at least 3 characters.',
            'permissions.required' => 'At least one permission is required.',
            'permissions.min' => 'At least one permission must be selected.',
            'permissions.*.exists' => 'One or more selected permissions are invalid.',
        ];
    }
}
