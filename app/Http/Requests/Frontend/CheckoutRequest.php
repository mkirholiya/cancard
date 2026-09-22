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
            'pickup_outlet_id'    => $this->pickup_outlet_id && $this->pickup_outlet_id !== '' ? (int)$this->pickup_outlet_id : null,
            'delivery_method'     => in_array($this->delivery_method, ['shipping', 'pickup']) ? $this->delivery_method : 'shipping',
            'same_as_billing'     => filter_var($this->same_as_billing, FILTER_VALIDATE_BOOLEAN),
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $isShippingRequired = ($this->delivery_method !== 'pickup') && !$this->same_as_billing && !$this->shipping_address_id;

        return [
            'email' => 'required|email|max:255',

            // Delivery method & Pickup outlet
            'delivery_method'  => 'required|string|in:shipping,pickup',
            'pickup_outlet_id' => 'required_if:delivery_method,pickup|nullable|integer|exists:pickup_outlets,id',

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

            // Shipping address fields (only required when delivery_method is shipping and not same as billing)
            'shipping_address_id' => 'nullable|integer',
            'same_as_billing'     => 'nullable',

            'sstreetaddress1' => [
                'nullable',
                'string',
                'max:255',
                Rule::requiredIf($isShippingRequired),
            ],

            'sstreetaddress2' => 'nullable|string|max:255',

            'scity' => [
                'nullable',
                'string',
                'max:255',
                Rule::requiredIf($isShippingRequired),
            ],

            'scountry_id' => [
                'nullable',
                'integer',
                Rule::requiredIf($isShippingRequired),
            ],

            'sprovince_id' => [
                'nullable',
                'integer',
                Rule::requiredIf($isShippingRequired),
            ],

            'spostcode'  => [
                'nullable',
                'string',
                'max:255',
                Rule::requiredIf($isShippingRequired),
                Rule::when(
                    $isShippingRequired,
                    [new ZipCodeRule($this->scountry_id, $this->same_as_billing)]
                ),
            ],

            'purchaseno'  => 'required_if:payment_type,Purchase Order|nullable|string|max:255',
            'purchasedoc' => 'required_if:payment_type,Purchase Order|nullable|file|mimes:pdf,doc,docx|max:5120',

            // payment_type is required; Stripe card fields are handled separately in PaymentController
            'payment_type' => 'required|string|in:ONLINE,Purchase Order,COD',
            'acceptance'   => 'required',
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
            'email.required'            => 'Email address is required',
            'pickup_outlet_id.required_if' => 'Please select an available pickup outlet for store pickup.',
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

            'purchaseno.required_if'  => 'PO number is required',
            'purchaseno.max'          => 'PO number is too long',
            'purchasedoc.required_if' => 'PO document is required',
            'purchasedoc.mimes'       => 'Please upload a PDF, DOC, or DOCX file',
            'purchasedoc.max'         => 'File size must be less than 5MB',

            'payment_type.required'   => 'Please select a payment method.',
            'payment_type.in'         => 'Invalid payment method selected.',
            'spostcode.required_without' => 'The post code field is required.',
            'acceptance.required'     => 'You must accept the terms and conditions',
        ];
    }
}
