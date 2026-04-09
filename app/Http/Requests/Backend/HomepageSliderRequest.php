<?php

namespace App\Http\Requests\Backend;

use Illuminate\Foundation\Http\FormRequest;

class HomepageSliderRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $isUpdate = !empty($this->route('id'));

        return [
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:1000',
            'button_text' => 'nullable|string|max:100',
            'button_link' => 'nullable|string|max:255',
            'secondary_button_text' => 'nullable|string|max:100',
            'secondary_button_link' => 'nullable|string|max:255',
            'desktop_image' => $isUpdate ? 'nullable|image|mimes:jpeg,jpg,png,webp|max:4096' : 'required|image|mimes:jpeg,jpg,png,webp|max:4096',
            'mobile_image' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:4096',
            'image_alt_text' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer|min:0',
            'status' => 'required|in:0,1',
        ];
    }
}
