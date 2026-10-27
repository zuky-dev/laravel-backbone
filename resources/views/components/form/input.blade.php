@php
    $attributeString = \App\Core\Helpers\FormHelper::attributeString($attr ?? []);
@endphp

<div class="mb-3">
    <div class="form-floating @isset($wire) @error($wire) is-invalid @enderror @endisset">
        <input
            class="form-control @isset($wire) @error($wire) is-invalid @enderror @endisset {{ $inputClasses ?? '' }}"
            id="{{ $id }}"
            type="{{ $type ?? 'text' }}"
            value="{{ $value ?? null }}"
            aria-describedby="invalid-{{ $id }}"
            @isset($wire)
                {{ 'wire:model' . (isset($wireOption) ? '.' . $wireOption : '') . '=' . $wire }}
            @endisset
            placeholder="placeholder"
            {!! $attributeString !!}
        >
        <label for="{{ $id }}">{{ $label }}</label>
    </div>
    @isset($wire)
        @error($wire)
            <div
                class="invalid-feedback"
                id="invalid-{{ $id }}"
            >{{ $message }}</div>
        @enderror
    @endisset
</div>
