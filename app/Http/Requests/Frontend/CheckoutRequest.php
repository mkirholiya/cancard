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

    /**
     * Prepare inputs prior to validation.
     */
    protected function prepareForValidation()
    {
        // Normalize postcodes: trim, uppercase, and format Canadian postal codes
        $bpostcode = $this->bpostcode ? trim(strtoupper($this->bpostcode)) : null;
        $spostcode = $this->spostcode ? trim(strtoupper($this->spostcode)) : null;

        if ($bpostcode && preg_match('/^[A-Z]\d[A-Z]\d[A-Z]\d$/', $bpostcode)) {
            $bpostcode = substr($bpostcode, 0, 3) . ' ' . substr($bpostcode, 3);
        }
        if ($spostcode && preg_match('/^[A-Z]\d[A-Z]\d[A-Z]\d$/', $spostcode)) {
            $spostcode = substr($spostcode, 0, 3) . ' ' . substr($spostcode, 3);
        }

        // Phone fallback (phoneno or bphoneno or auth user)
        $phone = $this->phoneno ?? $this->bphoneno ?? null;
        if (empty($phone) && auth()->check() && !empty(auth()->user()->phoneno)) {
            $phone = auth()->user()->phoneno;
        }
        if ($phone) {
            $phone = trim($phone);
        }

        // Email fallback to auth user if not supplied
        $email = $this->email ? trim(strtolower($this->email)) : null;
        if (empty($email) && auth()->check() && !empty(auth()->user()->email)) {
            $email = trim(strtolower(auth()->user()->email));
        }

        $this->merge([
            'email'               => $email,
            'billing_address_id'  => $this->billing_address_id && $this->billing_address_id !== '' ? (int)$this->billing_address_id : null,
            'shipping_address_id' => $this->shipping_address_id && $this->shipping_address_id !== '' ? (int)$this->shipping_address_id : null,
            'pickup_outlet_id'    => $this->pickup_outlet_id && $this->pickup_outlet_id !== '' ? (int)$this->pickup_outlet_id : null,
            'bcountry_id'         => $this->bcountry_id && $this->bcountry_id !== '' ? (int)$this->bcountry_id : null,
            'scountry_id'         => $this->scountry_id && $this->scountry_id !== '' ? (int)$this->scountry_id : null,
            'bprovince_id'        => $this->bprovince_id && $this->bprovince_id !== '' ? (int)$this->bprovince_id : null,
            'sprovince_id'        => $this->sprovince_id && $this->sprovince_id !== '' ? (int)$this->sprovince_id : null,
            'delivery_method'     => in_array($this->delivery_method, ['shipping', 'pickup']) ? $this->delivery_method : 'shipping',
            'same_as_billing'     => filter_var($this->same_as_billing, FILTER_VALIDATE_BOOLEAN),
            'bpostcode'           => $bpostcode,
            'spostcode'           => $spostcode,
            'phoneno'             => $phone,
            'bcity'               => $this->bcity ? trim($this->bcity) : null,
            'scity'               => $this->scity ? trim($this->scity) : null,
            'bstreetaddress1'     => $this->bstreetaddress1 ? trim($this->bstreetaddress1) : null,
            'sstreetaddress1'     => $this->sstreetaddress1 ? trim($this->sstreetaddress1) : null,
            'bfirstname'          => $this->bfirstname ? trim($this->bfirstname) : null,
            'blastname'           => $this->blastname ? trim($this->blastname) : null,
            'sfirstname'          => $this->sfirstname ? trim($this->sfirstname) : null,
            'slastname'           => $this->slastname ? trim($this->slastname) : null,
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
        $isEmailRequired    = !auth()->check() || empty(auth()->user()->email);

        return [
            'email' => [
                Rule::requiredIf($isEmailRequired),
                'nullable',
                'email:filter',
                'max:255',
            ],

            // Delivery method & Pickup outlet
            'delivery_method'  => 'required|string|in:shipping,pickup',
            'pickup_outlet_id' => 'required_if:delivery_method,pickup|nullable|integer|exists:pickup_outlets,id',

            // Billing address - either selected from list OR form filled with all required fields
            'billing_address_id' => 'nullable|integer|exists:addresses,id',

            // Billing form fields
            'bfirstname' => 'nullable|string|min:2|max:255',
            'blastname'  => 'nullable|string|min:2|max:255',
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
            'bcountry_id'  => [
                'nullable',
                'integer',
                'exists:countries,id',
                Rule::requiredIf(is_null($this->billing_address_id)),
            ],
            'bprovince_id' => [
                'nullable',
                'integer',
                'exists:provinces,id',
                Rule::requiredIf(is_null($this->billing_address_id)),
            ],
            'bpostcode'  => [
                'nullable',
                'string',
                'max:20',
                Rule::requiredIf(is_null($this->billing_address_id)),
                Rule::when(
                    is_null($this->billing_address_id),
                    [new ZipCodeRule($this->bcountry_id)]
                ),
            ],
            'phoneno'     => 'nullable|string|max:30',
            'companyname' => 'nullable|string|max:255',
            'ordernotes'  => 'nullable|string|max:2000',

            // Shipping address fields (only required when delivery_method is shipping and not same as billing)
            'shipping_address_id' => 'nullable|integer|exists:addresses,id',
            'same_as_billing'     => 'nullable|boolean',

            'sfirstname' => 'nullable|string|min:2|max:255',
            'slastname'  => 'nullable|string|min:2|max:255',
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
                'exists:countries,id',
                Rule::requiredIf($isShippingRequired),
            ],
            'sprovince_id' => [
                'nullable',
                'integer',
                'exists:provinces,id',
                Rule::requiredIf($isShippingRequired),
            ],
            'spostcode'  => [
                'nullable',
                'string',
                'max:20',
                Rule::requiredIf($isShippingRequired),
                Rule::when(
                    $isShippingRequired,
                    [new ZipCodeRule($this->scountry_id, $this->same_as_billing)]
                ),
            ],

            // Purchase Order & Payment fields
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
            'email.required'            => 'Email address is required.',
            'email.email'               => 'Please enter a valid email address.',
            'email.max'                 => 'Email address is too long.',

            'delivery_method.required'  => 'Please select a delivery method.',
            'delivery_method.in'        => 'Invalid delivery method selected.',
            'pickup_outlet_id.required_if' => 'Please select an available pickup outlet for store pickup.',
            'pickup_outlet_id.exists'   => 'The selected pickup outlet is invalid.',

            'billing_address_id.exists' => 'The selected billing address is invalid.',
            'shipping_address_id.exists'=> 'The selected shipping address is invalid.',

            'bfirstname.string' => 'Please enter a valid first name.',
            'bfirstname.min'    => 'First name must be at least 2 characters.',
            'bfirstname.max'    => 'First name is too long.',

            'blastname.string'  => 'Please enter a valid last name.',
            'blastname.min'     => 'Last name must be at least 2 characters.',
            'blastname.max'     => 'Last name is too long.',

            'bstreetaddress1.required' => 'Street address is required.',
            'bstreetaddress1.string'   => 'Please enter a valid street address.',
            'bstreetaddress1.max'      => 'Street address is too long.',

            'bcity.required' => 'City is required.',
            'bcity.string'   => 'Please enter a valid city name.',
            'bcity.max'      => 'City name is too long.',

            'bcountry_id.required' => 'Please select a country.',
            'bcountry_id.integer'  => 'Please select a valid country.',
            'bcountry_id.exists'   => 'The selected country is invalid.',

            'bprovince_id.required' => 'Please select a province/state.',
            'bprovince_id.integer'  => 'Please select a valid province/state.',
            'bprovince_id.exists'   => 'The selected province/state is invalid.',

            'bpostcode.required' => 'Postal code is required.',
            'bpostcode.string'   => 'Please enter a valid postal code.',
            'bpostcode.max'      => 'Postal code is too long.',

            'sfirstname.string' => 'Please enter a valid first name.',
            'sfirstname.min'    => 'First name must be at least 2 characters.',
            'sfirstname.max'    => 'First name is too long.',

            'slastname.string'  => 'Please enter a valid last name.',
            'slastname.min'     => 'Last name must be at least 2 characters.',
            'slastname.max'     => 'Last name is too long.',

            'sstreetaddress1.required' => 'Street address is required.',
            'sstreetaddress1.string'   => 'Please enter a valid street address.',
            'sstreetaddress1.max'      => 'Street address is too long.',

            'scity.required' => 'City is required.',
            'scity.string'   => 'Please enter a valid city name.',
            'scity.max'      => 'City name is too long.',

            'scountry_id.required' => 'Please select a country.',
            'scountry_id.integer'  => 'Please select a valid country.',
            'scountry_id.exists'   => 'The selected country is invalid.',

            'sprovince_id.required' => 'Please select a province/state.',
            'sprovince_id.integer'  => 'Please select a valid province/state.',
            'sprovince_id.exists'   => 'The selected province/state is invalid.',

            'spostcode.required' => 'Postal code is required.',
            'spostcode.string'   => 'Please enter a valid postal code.',
            'spostcode.max'      => 'Postal code is too long.',

            'phoneno.max'        => 'Phone number is too long.',

            'purchaseno.required_if'  => 'PO number is required when paying with Purchase Order.',
            'purchaseno.max'          => 'PO number is too long.',
            'purchasedoc.required_if' => 'PO document is required when paying with Purchase Order.',
            'purchasedoc.mimes'       => 'Please upload a PDF, DOC, or DOCX file.',
            'purchasedoc.max'         => 'File size must be less than 5MB.',

            'payment_type.required'   => 'Please select a payment method.',
            'payment_type.in'         => 'Invalid payment method selected.',
            'acceptance.required'     => 'You must accept the terms and conditions to proceed.',
        ];
    }
}
