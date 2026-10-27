@php
    $attributeString = \App\Core\Helpers\FormHelper::attributeString($attr ?? []);
@endphp
<div class="mb-3">
    <div class="form-control">
        <span class="form-label-as-float">
            {{ $label }}
        </span>
        <div>
            <div
                class="code-editor"
                data-language="{{ $language }}"
                id="{{ $id }}-editor"
            >
            </div>
            <textarea
                class="d-none"
                id="{{ $id }}"
                x-init="$dispatch('reinitCodeEditors')"
                @isset($wire)
                {{ 'wire:model' . (isset($wireOption) ? '.' . $wireOption : '') . '=' . $wire }}
            @endisset
            >{{ $value ?? '' }}</textarea>
        </div>
    </div>
</div>
