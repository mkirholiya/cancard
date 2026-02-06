<?php

namespace App\Http\Requests\Frontend;

use App\Rules\ZipCodeRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CheckoutRequest extends FormRequest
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

    protected function prepareForValidation()
    {
        $this->merge([
            'billing_address_id'  => $this->billing_address_id && $this->billing_address_id !== '' ? (int)$this->billing_address_id : null,
            'shipping_address_id' => $this->shipping_address_id && $this->shipping_address_id !== '' ? (int)$this->shipping_address_id : null,
            'same_as_billing' => filter_var($this->same_as_billing, FILTER_VALIDATE_BOOLEAN),
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'email' => 'required|email|max:255',

            // Billing address - either selected from list OR form filled with all required fields
            'billing_address_id' => 'nullable|integer',

            // Billing form fields - optional since user info comes from account
            'bfirstname' => 'nullable|string|min:3|max:255',
            'blastname'  => 'nullable|string|min:3|max:255',
            'bstreetaddress1' => [
                'nullable',
                'string',
                'max:255',
                Rule::requiredIf(is_null($this->billing_address_id)),
            ],
            'bstreetaddress2' => 'nullable|string|max:255',
            'bcity' => [
                'nullable',
                'string',
                'max:255',
                Rule::requiredIf(is_null($this->billing_address_id)),
            ],
            'bpostcode'  => [
                'nullable',
                'string',
                'max:255',
                Rule::requiredIf(is_null($this->billing_address_id)),
                Rule::when(
                    is_null($this->billing_address_id),
                    [new ZipCodeRule($this->bcountry_id)]
                ),
            ],
            'bcountry_id'  => [
                'nullable',
                'integer',
                Rule::requiredIf(is_null($this->billing_address_id)),
            ],
            'bprovince_id' => [
                'nullable',
                'integer',
                Rule::requiredIf(is_null($this->billing_address_id)),
            ],

            // Shipping address fields
            'shipping_address_id' => 'nullable|integer',
            'same_as_billing'     => 'nullable',

            'sstreetaddress1' => [
                'nullable',
                'string',
                'max:255',
                Rule::requiredIf(!$this->same_as_billing && !$this->shipping_address_id),
            ],

            'sstreetaddress2' => 'nullable|string|max:255',

            'scity' => [
                'nullable',
                'string',
                'max:255',
                Rule::requiredIf(!$this->same_as_billing && !$this->shipping_address_id),
            ],

            'scountry_id' => [
                'nullable',
                'integer',
                Rule::requiredIf(!$this->same_as_billing && !$this->shipping_address_id),
            ],

            'sprovince_id' => [
                'nullable',
                'integer',
                Rule::requiredIf(!$this->same_as_billing && !$this->shipping_address_id),
            ],

            'spostcode'  => [
                'nullable',
                'string',
                'max:255',
                Rule::requiredIf(!$this->same_as_billing && !$this->shipping_address_id),
                Rule::when(
                    !$this->same_as_billing && !$this->shipping_address_id,
                    [new ZipCodeRule($this->scountry_id, $this->same_as_billing)]
                ),
            ],

            'purchaseno' => 'required_if:payment_type,Purchase Order|nullable|string|max:255',
            'purchasedoc'  => 'required_if:payment_type,Purchase Order|nullable|file|mimes:pdf,doc,docx|max:5120',

            // Credit card fields - required when ONLINE payment is selected
            'card_number' => 'required_if:payment_type,ONLINE|nullable|string|max:19',
            'card_cvc' => 'required_if:payment_type,ONLINE|nullable|string|digits:3',
            'card_month' => 'required_if:payment_type,ONLINE|nullable|numeric|between:1,12',
            'card_year' => 'required_if:payment_type,ONLINE|nullable|string|digits:4',
            'acceptance' => 'required',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'email.required' => 'Email address is required',
            'email.email' => 'Please enter a valid email address',
            'email.max' => 'Email address is too long',

            'bfirstname.string' => 'Please enter a valid first name',
            'bfirstname.min' => 'First name must be at least 3 characters',
            'bfirstname.max' => 'First name is too long',

            'blastname.string' => 'Please enter a valid last name',
            'blastname.min' => 'Last name must be at least 3 characters',
            'blastname.max' => 'Last name is too long',

            'bstreetaddress1.required' => 'Street address is required',
            'bstreetaddress1.string' => 'Please enter a valid street address',
            'bstreetaddress1.max' => 'Street address is too long',

            'bcity.required' => 'City is required',
            'bcity.string' => 'Please enter a valid city name',
            'bcity.max' => 'City name is too long',

            'bpostcode.required' => 'Postal code is required',
            'bpostcode.string' => 'Please enter a valid postal code',
            'bpostcode.max' => 'Postal code is too long',

            'bcountry_id.required' => 'Please select a country',
            'bcountry_id.integer' => 'Please select a valid country',

            'bprovince_id.integer' => 'Please select a valid province/state',

            'sstreetaddress1.required' => 'Street address is required',
            'sstreetaddress1.string' => 'Please enter a valid street address',
            'sstreetaddress1.max' => 'Street address is too long',

            'scity.required' => 'City is required',
            'scity.string' => 'Please enter a valid city name',
            'scity.max' => 'City name is too long',

            'spostcode.required' => 'Postal code is required',
            'spostcode.string' => 'Please enter a valid postal code',
            'spostcode.max' => 'Postal code is too long',

            'scountry_id.required' => 'Please select a country',
            'scountry_id.integer' => 'Please select a valid country',

            'sprovince_id.integer' => 'Please select a valid province/state',

            'purchaseno.required_if' => 'PO number is required',
            'purchaseno.max' => 'PO number is too long',
            'purchasedoc.required_if' => 'PO document is required',
            'purchasedoc.mimes' => 'Please upload a PDF, DOC, or DOCX file',
            'purchasedoc.max' => 'File size must be less than 5MB',

            'card_number.required_if' => 'Card number is required',
            'card_cvc.required_if' => 'CVC is required',
            'card_cvc.digits' => 'CVC must be 3 digits',
            'card_month.required_if' => 'Expiry month is required',
            'card_month.between' => 'Expiry month must be between 1 and 12',
            'card_year.required_if' => 'Expiry year is required',
            'card_year.digits' => 'Expiry year must be 4 digits',

            'spostcode.required_without' => 'The post code field is required.',
            'acceptance.required' => 'You must accept the terms and conditions',
        ];
    }
}
