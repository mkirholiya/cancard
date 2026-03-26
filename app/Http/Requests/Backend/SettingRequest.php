<?php

namespace App\Http\Requests\Backend;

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

        return [
            'key' => $keyRules,
            'value' => ['nullable', 'string'],
        ];
    }
}
