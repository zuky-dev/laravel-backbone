@php
    $attrString = '';
    foreach ($attributes as $name => $value) {
        if (is_numeric($name)) {
            $attrString .= "$value ";
        } else {
            $attrString .= "$name=\"$value\" ";
        }
    }
@endphp

@isset ($href)
    <a
        href="{{ $href }}"
        class="btn btn-{{ $type }} {{ $classes ?? ''}}"
        wire:navigate
        {{ $attrString }}
    >
        {!! $slot !!}
    </a>
@else
    <button
        class="btn btn-{{ $type }} {{ $classes ?? ''}}"
        type="{{ $attributes['type'] ?? 'button' }}"
        {{ $attrString }}
    >
        {!! $slot !!}
    </button>
@endif