<?php

namespace App\Http\Requests\Backend;

use Illuminate\Foundation\Http\FormRequest;

class QuoteRequest extends FormRequest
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
            'quote_id' => 'required|exists:quotes,id',
            'quote_files' => 'required|array|max:4',
            'quote_files.*' => 'nullable|file|mimes:pdf|max:2048',
            'message' => 'nullable|string|max:1000',
        ];
    }
}
