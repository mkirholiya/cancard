<?php

namespace App\Http\Requests\Backend;

use App\Models\Setting;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SettingRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $setting = $this->route('setting');

        $keyRules = ['string', 'max:255', Rule::unique('settings', 'key')->ignore(optional($setting)->id)];
        array_unshift($keyRules, $setting ? 'sometimes' : 'required');

        $resolvedGroup = $this->input('group_name');
        if ($resolvedGroup === null || $resolvedGroup === '') {
            $resolvedGroup = optional($setting)->group_name;
        }

        $valueRules = ['nullable', 'string'];
        if ($resolvedGroup === 'orders') {
            $valueRules = ['required', 'string', Rule::exists('order_statuses', 'code')];
        }

        $groupRules = ['required', 'string', 'max:64', Rule::in(Setting::formGroupNames())];

        return [
            'key' => $keyRules,
            'group_name' => $groupRules,
            'value' => $valueRules,
        ];
    }

}
