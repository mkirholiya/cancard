<?php

namespace App\Http\Requests\Backend;

use Illuminate\Foundation\Http\FormRequest;

class TestimonialRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $id = $this->route('testimonial') ? $this->route('testimonial')->id : null;

        return [
            'customer_name' => 'required|string|max:255',
            'rating'        => 'required|integer|min:1|max:5',
            'review_text'   => 'required|string',
            'customer_image'=> [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,gif,webp',
                'max:2048',
                $id ? 'sometimes' : 'nullable',
            ],
            'status'        => 'required|in:1,0',
            'order'         => 'nullable|integer|min:0',
        ];
    }

    public function messages()
    {
        return [
            'customer_name.required' => 'Customer name is required.',
            'rating.required'        => 'Rating is required.',
            'rating.min'             => 'Rating must be at least 1.',
            'rating.max'             => 'Rating cannot exceed 5.',
            'review_text.required'   => 'Review text is required.',
        ];
    }
}
