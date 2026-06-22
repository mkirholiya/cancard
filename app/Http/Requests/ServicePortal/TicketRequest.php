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
            'subject' => 'required|string|max:255',
            'product_name' => 'required|string|max:255',
            'product_name_other' => 'required_if:product_name,Other|nullable|string|max:255',
            'serial_number' => 'required|string|max:255',
            'description' => 'required|string|max:1200',
            'file_attachment' => 'nullable|file|mimes:jpeg,png,jpg,gif,webp,mp4,mov,avi,pdf,zip,doc,docx|max:5120',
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
            'file_attachment.file' => 'Attachment must be a valid file',
            'file_attachment.mimes' => 'Attachment must be an image, video, PDF, zip or office document',
            'file_attachment.max' => 'Attachment may not be greater than 5MB',
        ];
    }
}
