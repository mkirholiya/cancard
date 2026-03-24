<?php

namespace App\Http\Requests\Backend;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RefundRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->guard('admin')->check();
    }

    public function rules(): array
    {
        $type = $this->input('refund_type');

        return [
            'refund_type'   => ['required', Rule::in(['full', 'partial', 'offline'])],
            'refund_amount' => [
                'nullable',
                Rule::requiredIf($type === 'partial' || $type === 'offline'),
                'numeric',
                'min:0.01',
            ],
            'refund_reason' => [
                'nullable',
                'string',
                'max:500',
                Rule::requiredIf($type !== 'full'),
            ],
            'refund_notes'  => 'nullable|string|max:1000',
            'stripe_reason' => [
                'nullable',
                Rule::in(['duplicate', 'fraudulent', 'requested_by_customer']),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'refund_type.required'   => 'Please select a refund type.',
            'refund_type.in'         => 'Invalid refund type selected.',
            'refund_amount.required' => 'Refund amount is required for partial and offline refunds.',
            'refund_amount.numeric'  => 'Refund amount must be a number.',
            'refund_amount.min'      => 'Refund amount must be at least $0.01.',
            'refund_reason.required' => 'Please provide a reason for this refund.',
            'stripe_reason.in'       => 'Invalid Stripe refund reason.',
        ];
    }
}
