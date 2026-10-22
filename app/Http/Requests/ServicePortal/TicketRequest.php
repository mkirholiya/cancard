<?php

namespace App\Http\Requests\ServicePortal;

use Illuminate\Foundation\Http\FormRequest;

class TicketRequest extends FormRequest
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
        return [
            'created_by' => 'nullable|string|max:255',
            'contact_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'company_name' => 'nullable|string|max:255',
            'location' => 'required|string|max:1000',
            'ship_to' => 'nullable|string|max:1000',
            'product_name' => 'required|string|max:255',
            'manufacture' => 'nullable|string|max:255',
            'serial_number' => 'nullable|string|max:255',
            'po_no' => 'nullable|string|max:100',
            'customer_no' => 'nullable|string|max:100',
            'reference_no' => 'nullable|string|max:100',
            'tracking_no' => 'nullable|string|max:100',
            'tracking_company' => 'nullable|string|max:100',
            'work_order_no' => 'nullable|string|max:100',
            'case_no' => 'nullable|string|max:100',
            'subject' => 'required|string|max:255',
            'description' => 'required|string|max:2000',
            'file_attachment' => 'nullable|array',
            'file_attachment.*' => 'nullable|max:30720',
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
            'subject.required' => 'Please enter a request subject',
            'product_name.required' => 'Please enter product name',
            'product_name_other.required_if' => 'Please specify the other product details',
            'product_name_other.max' => 'Other product details may not exceed 255 characters',
            'serial_number.required' => 'Please enter serial number / part number',
            'description.required' => 'Please describe the issue',
            'file_attachment.array' => 'Attachments must be uploaded as an array',
            'file_attachment.*.file' => 'Each attachment must be a valid file',
            'file_attachment.*.mimes' => 'Each attachment must be an image, video, PDF, zip or office document',
            'file_attachment.*.max' => 'Each attachment may not be greater than 30MB',
        ];
    }
}
