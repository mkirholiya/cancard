<?php

namespace App\Http\Requests\Frontend;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;

class CalculateTaxRequest extends FormRequest
{
    /**
     * Validate a plain Request (e.g. programmatic call from CheckoutController) and return a FormRequest instance.
     */
    public static function fromHttpRequest(Request $request): self
    {
        $instance = static::createFrom($request);
        $instance->setContainer(app());
        $instance->setRedirector(app('redirect'));
        if ($request->getRouteResolver()) {
            $instance->setRouteResolver($request->getRouteResolver());
        }
        $instance->validateResolved();

        return $instance;
    }

    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'amount'      => 'required|numeric|min:0',
            'shipping'    => 'nullable|numeric|min:0',
            'to_country'  => 'nullable|string|max:32',
            'to_zip'      => 'nullable|string|max:20',
            'to_state'    => 'nullable|string|max:10',
            'to_city'     => 'nullable|string|max:100',
            'to_street'   => 'nullable|string|max:255',
            'address_id'  => 'nullable|integer|exists:addresses,id',
            'province_id' => 'nullable|integer|exists:provinces,id',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => $validator->errors()->first() ?: 'Invalid tax request.',
        ], 422));
    }
}
