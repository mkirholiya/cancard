<?php

namespace App\Http\Requests\Frontend;

use App\Models\User;
use App\Rules\ZipCodeRule;
use Illuminate\Foundation\Http\FormRequest;

class ProfileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        // User can only update self profile
        return auth()->id() == $this->route('user')->id;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'posttitle' => ['required', 'string'],
            'company' => ['required', 'string', 'max:255'],
            'officeno' => ['nullable', 'phone'],
            'phoneno' => ['required', 'phone'],
            // 'corporateaddress' => ['required', 'string'],
            // 'city' => ['required', 'string'],
            // 'country' => ['required', 'exists:countries,id'],
            // 'province' => ['required', 'exists:provinces,id'],
            // 'zipcode' => ['required', 'string', new ZipCodeRule($this->country)],
            'applications.*' => ['nullable', 'exists:applications,id'],
        ];
    }

    /**
     * Summary of messages
     * @return array{city.required: string, company.required: string, corporateaddress.required: string, country.required: string, name.required: string, officeno.required: string, phoneno.required: string, posttitle.required: string, province.required: string, zipcode.required: string}
     */
    public function messages() {
        return [
                'name.required' => 'Name Required',
                'posttitle.required' => 'Title/Role Required',
                'company.required' => 'Company Name Required',
                //'email.required' => 'Email Required',
                'officeno.required' => 'Office Phone Required',
                'phoneno.required' => 'Phone No Required',

                // 'corporateaddress.required' => 'Address Line 1 Required',
                // 'city.required' => 'City Required',
                // 'country.required' => 'Country Required',
                // 'province.required' => 'Province/State Required',
                // 'zipcode.required' => 'Zipcode/Postal Code Required',
                // 'zipcode.zipcode' => 'Invalid Zipcode/Postal Code',

        ];
    }
}
