<?php

namespace App\Http\Requests\Backend;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PermissionRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $permission = $this->route('permission');
        $permissionId = $permission instanceof \Spatie\Permission\Models\Permission
            ? $permission->getKey()
            : null;

        return [
            'name' => [
                'required',
                'string',
                'min:3',
                'max:255',
                'regex:/^admin(\.[a-z0-9-]+)+$/i',
                Rule::unique('permissions', 'name')
                    ->where('guard_name', 'admin')
                    ->ignore($permissionId),
            ],
            'guard_name' => 'required|string|in:admin',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Please enter name.',
            'name.string' => 'Name must be string.',
            'name.min' => 'Name must be minimum 3 characters.',
            'name.max' => 'Name must be maximum 255 characters.',
            'name.unique' => 'Name already exists.',
            'name.regex' => 'Name must be in valid format (e.g. admin.users.create).',
            'guard_name.required' => 'Please enter guard name.',
            'guard_name.string' => 'Guard name must be string.',
            'guard_name.in' => 'Guard must be admin.',
        ];
    }
}
