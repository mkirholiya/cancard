<?php

namespace App\Http\Requests\Backend;

use Illuminate\Foundation\Http\FormRequest;

class BlogRequest extends FormRequest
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
            'title' => 'required|max:255',
            'slug' => 'required|unique:news,slug,' . $this->id,
            'category_id' => 'required|exists:blog_categories,id',
            'description' => 'required',
            'bannerimage' => 'sometimes|file|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'bannerimagealttext' => 'nullable|max:255',
            'metatitle' => 'nullable|max:255',
            'metakeywords' => 'nullable|max:255',
            'metadescription' => 'nullable|max:255',

            'markup' => ['nullable', 'max:3000', function ($attribute, $value, $fail) {
                if (!is_null($value) && !is_object(json_decode($value)) && json_last_error() !== JSON_ERROR_NONE) {
                    $fail('The '.$attribute.' must be valid JSON.');
                }
            }],
            'status' => 'required|in:0,1',
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'The title field is required.',
            'title.max' => 'The title may not be greater than 255 characters.',

            'slug.required' => 'The slug field is required.',
            'slug.unique' => 'The slug has already been taken.',

            'category_id.required' => 'Please select a category.',
            'category_id.exists' => 'The selected category is invalid.',

            'description.required' => 'The content field is required.',

            'bannerimage.image' => 'The banner image must be an image.',
            'bannerimage.mimes' => 'The banner image must be a file of type: jpeg, png, jpg, gif, svg, webp.',
            'bannerimage.max' => 'The banner image may not be greater than 2MB.',

            'bannerimagealttext.max' => 'The banner image alt text may not be greater than 255 characters.',
            'metatitle.max' => 'The meta title may not be greater than 255 characters.',
            'metakeywords.max' => 'The meta keywords may not be greater than 255 characters.',
            'metadescription.max' => 'The meta description may not be greater than 255 characters.',
            'markup.max' => 'The markup may not be greater than 3000 characters.',
            'markup.json' => 'The markup must be valid JSON.',
            'status.required' => 'The status field is required.',
            'status.in' => 'The status must be 0 or 1.',
        ];
    }
}
