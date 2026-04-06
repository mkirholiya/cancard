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
        $isUpdate = $this->isMethod('PUT')
            || $this->isMethod('PATCH')
            || strtoupper((string) $this->input('_method')) === 'PUT';

        if ($isUpdate && $setting instanceof Setting) {
            return $this->updateRules($setting);
        }

        return $this->storeRules();
    }

    protected function storeRules(): array
    {
        $resolvedGroup = $this->input('group_name');

        return [
            'title' => ['required', 'string', 'max:255'],
            'group_name' => ['required', 'string', 'max:64', Rule::in(Setting::formGroupNames())],
            'value' => $this->valueRulesForGroup($resolvedGroup),
        ];
    }

    protected function updateRules($setting): array
    {
        if (! $setting instanceof Setting) {
            return [];
        }

        $resolvedGroup = $setting->group_name;
        $rules = [
            'title' => ['required', 'string', 'max:255'],
            'value' => $this->valueRulesForGroup($resolvedGroup),
        ];
        if (! $setting->is_default) {
            $rules['group_name'] = ['required', 'string', 'max:64', Rule::in(Setting::formGroupNames())];
        }

        return $rules;
    }

    /**
     * @param  string|null  $groupName
     */
    protected function valueRulesForGroup($groupName): array
    {
        if ($groupName === 'orders') {
            return ['required', 'string', Rule::exists('order_statuses', 'code')];
        }

        return ['nullable', 'string'];
    }
}
