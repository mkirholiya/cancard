<?php

namespace App\Http\Requests\Backend;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class CouponRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('coupon_name')) {
            $this->merge([
                'coupon_name' => strtoupper(preg_replace('/\s+/', '', (string) $this->input('coupon_name'))),
            ]);
        }
        if ($this->has('start_date') && trim((string) $this->input('start_date')) === '') {
            $this->merge(['start_date' => null]);
        }
        if ($this->has('coupon_validity') && trim((string) $this->input('coupon_validity')) === '') {
            $this->merge(['coupon_validity' => null]);
        }
    }

    public function rules(): array
    {
        $coupon = $this->route('coupon');
        $couponId = is_object($coupon) ? ($coupon->id ?? null) : $coupon;
        $uniqueCouponName = Rule::unique('coupons', 'coupon_name');
        if ($couponId !== null) {
            $uniqueCouponName->ignore($couponId);
        }

        $rules = [
            'coupon_name' => ['required', 'string', 'alpha_dash', 'min:3', 'max:255', $uniqueCouponName],
            'discount_type' => ['required', 'string', 'in:percentage,fixed'],
            'coupon_discount' => ['required', 'numeric', 'min:0'],
            'maximum_discount_amount' => ['nullable', 'numeric', 'min:0'],
            'allow_free_shipping' => ['nullable', 'boolean'],
            'start_date' => ['nullable', 'date'],
            'coupon_validity' => ['nullable', 'date'],
            'status' => ['nullable', 'boolean'],
            'products' => ['nullable', 'array'],
            'products.*' => ['required', 'exists:products,id'],
            'categories' => ['nullable', 'array'],
            'categories.*' => ['required', 'exists:categories,id'],
            'users' => ['nullable', 'array'],
            'users.*' => ['required', 'exists:users,id'],
            'minimum_spend' => ['nullable', 'numeric', 'min:0'],
            'used_count' => ['nullable', 'integer', 'min:0'],
        ];

        if ($this->filled('start_date')) {
            $rules['coupon_validity'][] = 'after_or_equal:start_date';
        }

        // Make maximum_discount_amount required when discount_type is percentage
        if ($this->input('discount_type') === 'percentage') {
            $rules['maximum_discount_amount'] = ['required', 'numeric', 'min:0'];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'coupon_name.required' => 'The coupon name field is required.',
            'coupon_name.string' => 'The coupon name field must be a string.',
            'coupon_name.min' => 'The coupon name field must be at least 3 characters.',
            'coupon_name.max' => 'The coupon name field must not be greater than 255 characters.',
            'coupon_name.unique' => 'The coupon name has already been taken.',
            'discount_type.required' => 'The discount type field is required.',
            'discount_type.string' => 'The discount type field must be a string.',
            'discount_type.in' => 'The discount type field must be either percentage or fixed.',
            'coupon_discount.required' => 'The coupon discount field is required.',
            'coupon_discount.numeric' => 'The coupon discount field must be a number.',
            'coupon_discount.min' => 'The coupon discount field must be at least 0.',
            'maximum_discount_amount.required' => 'The max discount amount field is required when discount type is percentage.',
            'maximum_discount_amount.numeric' => 'The max discount amount field must be a number.',
            'maximum_discount_amount.min' => 'The max discount amount field must be at least 0.',
            'allow_free_shipping.required' => 'The allow free shipping field is required.',
            'allow_free_shipping.boolean' => 'The allow free shipping field must be a boolean.',
            'start_date.required' => 'The start date field is required.',
            'start_date.date' => 'The start date field must be a date.',
            'coupon_validity.required' => 'The coupon validity field is required.',
            'coupon_validity.date' => 'The coupon validity field must be a date.',
            'coupon_validity.after_or_equal' => 'The coupon validity field must be after or equal to start date.',
            'status.required' => 'The status field is required.',
            'status.boolean' => 'The status field must be a boolean.',
            'products.array' => 'The products field must be an array.',
            'products.*.required' => 'The products field must contain valid elements.',
            'products.*.exists' => 'The products field contains invalid data.',
            'categories.array' => 'The categories field must be an array.',
            'categories.*.required' => 'The categories field must contain valid elements.',
            'categories.*.exists' => 'The categories field contains invalid data.',
            'users.array' => 'The users field must be an array.',
            'users.*.required' => 'The users field must contain valid elements.',
            'users.*.exists' => 'The users field contains invalid data.',
            'minimum_spend.numeric' => 'The minimum spend field must be a number.',
            'minimum_spend.min' => 'The minimum spend field must be at least 0.',
            'used_count.integer' => 'The used count field must be an integer.',
            'used_count.min' => 'The used count field must be at least 0.',
        ];
    }
}
