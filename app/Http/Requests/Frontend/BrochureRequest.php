<?php

namespace App\Http\Requests\Frontend;

use Illuminate\Foundation\Http\FormRequest;

class BrochureRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'contact_no' => 'required|numeric|digits_between:10,15',
            'company_name' => 'required|string|max:255',
            'product_id' => 'required|exists:products,id',
            'lang' => 'required|in:en,fr',
        ];
    }
    public function messages()
    {
        return [
            'contact_no.digits_between' => 'Phone must be between 10 and 15 digits.',
            'name.required' => 'Name is required.',
            'email.required' => 'Email is required.',
            'company_name.required' => 'Company name is required.',
            'lang.required' => 'Language is required.',
        ];
    }
}
