<?php

namespace App\Http\Requests\Backend;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $slugRule = Rule::unique('products', 'slug');
        $routeId = $this->route('id');
        if ($routeId !== null && $routeId !== '') {
            $slugRule->ignore($routeId);
        }

        return [
            'productname' => 'required|string|max:255',
            'status' => 'required',
            'slug' => ['required', 'string', 'max:255', $slugRule],
            'price' => 'required|numeric|min:0',
            'discountprice' => 'nullable|numeric|min:0',
            'hideprice' => 'nullable|in:0,1',
            'weight' => 'nullable|numeric|min:0',
            'length' => 'nullable|numeric|min:0',
            'width' => 'nullable|numeric|min:0',
            'height' => 'nullable|numeric|min:0',
            'acc_groups' => 'nullable|array',
            'acc_groups.*.name' => 'nullable|string|max:255',
            'acc_groups.*.items' => 'nullable|array',
            'acc_groups.*.items.*.name' => 'nullable|string|max:255',
            'acc_groups.*.items.*.price' => 'nullable|numeric|min:0',
            'acc_groups.*.items.*.item_image' => 'nullable|image|mimes:jpeg,jpg,png,webp,gif|max:4096',
            'acc_groups.*.items.*.item_image_existing' => 'nullable|string|max:255',
            'accessory_gallery_priority' => 'nullable|array',
            'accessory_gallery_priority.*' => 'nullable|string|max:255',
            'gallery_accessory_tags' => 'nullable|array',
            'gallery_accessory_tags.*' => 'nullable|array',
            'gallery_accessory_tags.*.*' => 'nullable|string|max:255',
            'unit_multiplier' => 'nullable|numeric|min:0.0001|max:999999',
            'allow_backorders' => 'nullable|boolean',
            'qty_discount_tiers' => 'nullable|array',
            'qty_discount_tiers.*.min_qty' => 'nullable|integer|min:1',
            'qty_discount_tiers.*.percent' => 'nullable|numeric|min:0|max:100',
            'replace_englishbrochure' => 'nullable|boolean',
            'replace_frenchbrochure' => 'nullable|boolean',
            'producttags' => 'nullable|string|max:255',
        ];
    }

    public function messages()
    {
        return [
            'productname.required' => 'Please enter product name.',
            'status.required' => 'Please select status.',
            'slug.required' => 'Please enter product slug.',
            'slug.unique' => 'This slug is already taken.',
            'price.required' => 'Please enter price.',
            'price.numeric' => 'Price must be a valid number.',
            'discountprice.numeric' => 'Discount price must be a valid number.',
        ];
    }
}
