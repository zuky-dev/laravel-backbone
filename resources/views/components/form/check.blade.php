<div class="mb-3">
    <div class="form-control">
        @isset($label)
            <span class="form-label-as-float">
                {{ $label }}
            </span>
        @endisset
        <div class="{{ $class ?? '' }}">
            @foreach ($boxes as $name => $value)
                <div class="{{ $wrapClass ?? '' }}">
                    <label class="form-check">
                        <input
                            type="checkbox"
                            class="form-check-input @isset($wire) @error($wire) is-invalid @enderror @endisset"
                            @isset($wire) wire:model{{ isset($wireOption) ? '.' . $wireOption : '' }}="{{ $wire }}" @endisset
                            aria-describedby="invalid-{{ $id }}"
                            value="{{ $value }}"
                        >
                        <span class="form-check-label">{{ $name }}</span>
                    </label>
                </div>
            @endforeach
            @isset($wire)
                @error($wire)
                    <div
                        id="invalid-{{ $id }}"
                        class="invalid-feedback"
                    >{{ $message }}</div>
                @enderror
            @endisset
        </div>
    </div>
</div>
