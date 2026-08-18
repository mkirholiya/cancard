<?php

namespace App\Http\Requests\ServicePortal;

use Illuminate\Foundation\Http\FormRequest;

class TicketReplyRequest extends FormRequest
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
            'message' => 'bail|required|string|min:5|max:1000',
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
            'message.required' => 'Please fill out this field.',
            'message.min' => 'Response message must be at least 5 characters.',
            'message.max' => 'Response message may not exceed 1000 characters.',
        ];
    }
}
