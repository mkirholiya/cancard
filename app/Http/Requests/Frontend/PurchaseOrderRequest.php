<?php

namespace App\Http\Requests\Frontend;

use Illuminate\Foundation\Http\FormRequest;

class PurchaseOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'order_id'    => 'required|integer|exists:orders,id',
            'purchaseno'  => 'required|string|max:100',
            'purchasedoc' => 'required|file|mimes:pdf,doc,docx|max:5120',
        ];
    }

    public function messages(): array
    {
        return [
            'order_id.required'     => 'Order reference is missing.',
            'order_id.exists'       => 'Order not found.',
            'purchaseno.required'   => 'Purchase Order number is required.',
            'purchaseno.max'        => 'Purchase Order number must not exceed 100 characters.',
            'purchasedoc.required'  => 'Please upload your Purchase Order document.',
            'purchasedoc.mimes'     => 'PO document must be a PDF, DOC, or DOCX file.',
            'purchasedoc.max'       => 'PO document must not exceed 5 MB.',
        ];
    }
}
