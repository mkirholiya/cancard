<?php

namespace App\Http\Requests\Backend;

use Illuminate\Foundation\Http\FormRequest;

class PermissionRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $id = $this->route('permission');

        return [
            'name' => [
                'required',
                'string',
                'min:3',
                'max:255',
                'unique:permissions,name,' . $id,
                'regex:/^[a-z]+\.[a-z]+\.[a-z]+$/u',
            ],
            'guard_name' => 'required|string|max:255',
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
            'name.regex' => 'Name must be in valid format (e.g. admin.user.create).',
            'guard_name.required' => 'Please enter guard name.',
            'guard_name.string' => 'Guard name must be string.',
            'guard_name.max' => 'Guard name must be maximum 255 characters.',
        ];
    }
}
