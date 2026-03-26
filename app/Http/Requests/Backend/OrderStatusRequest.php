<?php

namespace App\Http\Requests\Backend;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OrderStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = optional($this->route('order_status'))->id;

        return [
            'label'       => ['required', 'string', 'max:255', 'unique:order_statuses,label,' . $id],
            'badge_color' => [
                'required',
                'string',
                'max:32',
                Rule::in(['warning', 'info', 'success', 'danger', 'secondary', 'primary', 'dark']),
            ],
            'icon'        => ['required', 'string', 'max:255'],
            'sort_order'  => 'nullable|integer|min:0|max:1000',
            'is_active'   => 'nullable|boolean',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_active'  => $this->boolean('is_active'),
            'sort_order' => $this->input('sort_order', 0),
        ]);
    }

    public function messages(): array
    {
        return [
            'label.required'       => 'Display label is required.',
            'label.unique'         => 'This display label is already in use.',
            'badge_color.required' => 'Choose a badge color.',
            'badge_color.in'       => 'Choose a valid badge color.',
            'icon.required'        => 'Icon is required.',
            'icon.max'             => 'Icon may not be greater than 255 characters.',
        ];
    }
}
