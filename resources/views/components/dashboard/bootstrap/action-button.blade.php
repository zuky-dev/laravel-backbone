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

<button
    class="btn btn-{{ $type }} {{ $classes ?? '' }}"
    type="{{ $attributes['type'] ?? 'button' }}"
    {{ $attrString }}
    wire:click="{{ $methodName }}('{{ $modelId }}')"
>
    {!! $slot !!}
</button>
