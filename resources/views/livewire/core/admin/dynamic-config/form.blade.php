<x-bootstrap.modal
    :title="__('dashboard.forms.edit') . ': ' . $dynamicConfig->label"
    :index="$index"
>
    <div class="row mb-2">
        <div class="col-4">{{ __('admin/developer.dynamic-config.edit.code') }}:</div>
        <div class="col-8">{{ $dynamicConfig->name }}</div>
    </div>
    <div class="row mb-2">
        <div class="col-4">{{ __('admin/developer.dynamic-config.edit.default-value') }}:</div>
        <div class="col-8">
            @include('datatable.column.developer.dynamic-config.value-column', [
                'type' => $dynamicConfig->type,
                'value' => $dynamicConfig->defaultValue,
            ])
        </div>
    </div>
    <form wire:submit.prevent="updateValue">
        <x-dashboard.form.input
            id="dynamic-config-label"
            :label="__('admin/developer.dynamic-config.edit.name')"
            wire="label"
        />
        @switch($dynamicConfig->type)
            @case(\App\Models\Developer\DynamicConfig::TYPE_STRING)
                <x-dashboard.form.input
                    id="dynamic-config-value"
                    :label="__('admin/developer.dynamic-config.edit.value')"
                    wire="value"
                />
            @break

            @case(\App\Models\Developer\DynamicConfig::TYPE_DATETIME)
                <x-dashboard.form.datetime
                    id="dynamic-config-value"
                    :label="__('admin/developer.dynamic-config.edit.value')"
                    wire="value"
                />
            @break

            @case(\App\Models\Developer\DynamicConfig::TYPE_FLOAT)
                <x-dashboard.form.input
                    id="dynamic-config-value"
                    :label="__('admin/developer.dynamic-config.edit.value')"
                    wire="value"
                    type="number"
                    :attr="[
                        'step' => 0.01,
                    ]"
                />
            @break

            @case(\App\Models\Developer\DynamicConfig::TYPE_INTEGER)
                <x-dashboard.form.input
                    id="dynamic-config-value"
                    :label="__('admin/developer.dynamic-config.edit.value')"
                    wire="value"
                    type="number"
                    :attr="[
                        'step' => 1,
                    ]"
                />
            @break

            @case(\App\Models\Developer\DynamicConfig::TYPE_BOOLEAN)
                <x-dashboard.form.radio
                    id="dynamic-config-value"
                    :label="__('admin/developer.dynamic-config.edit.value')"
                    wire="value"
                    class="d-flex align-items-center justify-content-around"
                    :options="[
                        __('admin/developer.dynamic-config.edit.types.boolean.true') => '1',
                        __('admin/developer.dynamic-config.edit.types.boolean.false') => '0',
                    ]"
                />
            @break

            @case(\App\Models\Developer\DynamicConfig::TYPE_JSON)
                <x-dashboard.form.code
                    id="dynamic-config-value"
                    :label="__('admin/developer.dynamic-config.edit.value')"
                    wire="value"
                    language="json"
                />
            @break

            @default
        @endswitch
        <div class="flex-fill d-flex justify-content-end">
            <div class="d-flex align-items-end">
                <div class="btn-group">
                    <button
                        type="submit"
                        class="btn btn-success"
                    >
                        {{ __('dashboard.forms.save') }}
                    </button>
                </div>
            </div>
        </div>
    </form>
</x-bootstrap.modal>
