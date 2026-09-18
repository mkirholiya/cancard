<?php

namespace App\Http\Requests\Backend;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CurrencyRequest extends FormRequest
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
        $currencyId = $this->route('currency') ? $this->route('currency')->id : null;
        return [
            'currency_name' => 'required|string|max:255',
            'code' => 'required|string|min:3|max:20|unique:currencies,code,' . $currencyId,
            'currency_symbol' => 'required|string|max:10',
            'exchange_rate' => 'required|numeric|min:0',
            'decimal_numbers' => 'required|integer|min:0|max:4',
            'status' => 'required|in:active,inactive',
            'is_default' => 'boolean',
            'sort_order' => 'nullable|integer|min:0|max:99999',
            'description' => 'nullable|string',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'currency_name.required' => 'Currency name is required.',
            'code.required' => 'Currency code is required.',
            'code.unique' => 'Currency code must be unique.',
            'currency_symbol.required' => 'Currency symbol is required.',
            'exchange_rate.required' => 'Exchange rate is required.',
            'exchange_rate.numeric' => 'Exchange rate must be a number.',
            'decimal_numbers.required' => 'Decimal numbers is required.',
            'decimal_numbers.integer' => 'Decimal numbers must be an integer.',
            'status.required' => 'Status is required.',
            'status.in' => 'Status must be either active or inactive.',
        ];
    }
}
