<?php

namespace App\Http\Requests\Frontend;

use App\Rules\ZipCodeRule;
use Illuminate\Foundation\Http\FormRequest;

class AddressRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'firstname'    => 'required_if:address_type,billing|nullable|string|max:255',
            'lastname'     => 'required_if:address_type,billing|nullable|string|max:255',
            'address1'  => 'required|string|min:3|max:255',
            'address2'  => 'nullable|string|max:255',
            'country_id'   => 'required|integer|exists:countries,id',
            'province_id'  => 'required|integer|exists:provinces,id',
            'city'      => 'required|string|max:100',
            'address_type' => 'required|in:billing,shipping',
            'zipcode'   => ['required','string','max:20', new ZipCodeRule($this->country_id)],
        ];

        return $rules;
    }

    public function messages(): array
    {
        return [
            'firstname.required_if' => 'First name is required for billing addresses.',
            'firstname.max'        => 'The first name may not exceed 255 characters.',

            'lastname.required_if'  => 'Last name is required for billing addresses.',
            'lastname.max'         => 'The last name may not exceed 255 characters.',

            'address1.required'  => 'Please provide your primary address.',
            'address1.min'       => 'The primary address must be at least 3 characters long.',
            'address1.max'       => 'The primary address may not exceed 255 characters.',

            'address2.max'       => 'The secondary address may not exceed 255 characters.',

            'country_id.required'   => 'Please specify your country.',
            'country_id.exists'    => 'The selected country is invalid.',

            'province_id.required'  => 'Please specify your province/state.',
            'province_id.exists'    => 'The selected province is invalid.',

            'city.required'      => 'Please specify your city.',
            'city.max'           => 'The city name may not exceed 100 characters.',

            'address_type.required' => 'Please select an address type (Billing or Shipping).',
            'address_type.in'       => 'Address type must be either Billing or Shipping.',

            'zipcode.required'   => 'Please provide your ZIP/postal code.',
            'zipcode.max'        => 'The ZIP/postal code may not exceed 20 characters.',
        ];
    }
}
