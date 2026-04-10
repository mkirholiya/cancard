<?php

namespace App\Http\Requests\Frontend;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductSearchRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    protected function prepareForValidation()
    {
        $trimmed = trim((string) $this->input('search', ''));
        $this->merge([
            'search' => $trimmed === '' ? null : $trimmed,
        ]);
    }

    public function rules()
    {
        return [
            'search' => 'nullable|string|max:255',
        ];
    }

    public function messages()
    {
        return [];
    }
}
