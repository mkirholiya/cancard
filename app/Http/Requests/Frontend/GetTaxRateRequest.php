<?php

namespace App\Http\Requests\Frontend;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class GetTaxRateRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'to_country'  => 'required_without:address_id|string',
            'to_zip'      => 'required_without:address_id|string',
            'to_state'    => 'nullable|string',
            'address_id'  => 'nullable|integer|exists:addresses,id',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => $validator->errors()->first() ?: 'Invalid tax rate request.',
        ], 422));
    }
}
