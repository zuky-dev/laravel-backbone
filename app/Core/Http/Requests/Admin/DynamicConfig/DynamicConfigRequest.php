<?php

namespace App\Core\Http\Requests\Admin\DynamicConfig;

use App\Core\Http\Requests\LiveRequest;

class DynamicConfigRequest extends LiveRequest
{
    public function rules(
        array $data = []
    ): array {
        return [
            'label' => ['required', 'string'],
            'value' => ['required', 'string']
        ];
    }

    public function messages(): array
    {
        return [
            'label.required' => __('admin/developer.dynamic-config.rules.label.required'),
            'value.required' => __('admin/developer.dynamic-config.rules.value.required'),
        ];
    }
}
