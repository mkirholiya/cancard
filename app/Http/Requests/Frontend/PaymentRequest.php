<?php

namespace App\Http\Requests\Frontend;

use Illuminate\Foundation\Http\FormRequest;

class PaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'payment_intent_id' => 'required|string|starts_with:pi_',
            'order_id'          => 'required|integer|exists:orders,id',
        ];
    }

    public function messages(): array
    {
        return [
            'payment_intent_id.required'    => 'Payment reference is missing.',
            'payment_intent_id.starts_with' => 'Invalid payment reference.',
            'order_id.required'             => 'Order reference is missing.',
            'order_id.exists'               => 'Order not found.',
        ];
    }
}
