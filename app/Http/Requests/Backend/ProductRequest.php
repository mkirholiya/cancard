<?php

namespace App\Http\Requests\Backend;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $slugRule = Rule::unique('products', 'slug');
        $routeId = $this->route('id');
        if ($routeId !== null && $routeId !== '') {
            $slugRule->ignore($routeId);
        }

        return [
            'productname' => 'required|string|max:255',
            'status' => 'required',
            'slug' => ['required', 'string', 'max:255', $slugRule],
            'price' => 'required|integer|min:0',
            'weight' => 'nullable|numeric|min:0',
            'length' => 'nullable|numeric|min:0',
            'width' => 'nullable|numeric|min:0',
            'height' => 'nullable|numeric|min:0',
            'replace_englishbrochure' => 'nullable|boolean',
            'replace_frenchbrochure' => 'nullable|boolean',
            'producttags' => 'nullable|string|max:255',
        ];
    }

    public function messages()
    {
        return [
            'productname.required' => 'Please enter product name.',
            'status.required' => 'Please select status.',
            'slug.required' => 'Please enter product slug.',
            'slug.unique' => 'This slug is already taken.',
            'price.required' => 'Please enter price.',
            'price.integer' => 'Price must be a whole number.',
        ];
    }
}
