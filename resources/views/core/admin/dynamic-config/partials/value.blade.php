@if ($type == \App\Core\Models\DynamicConfig::TYPE_JSON)
    <pre>{{ json_encode($value, JSON_PRETTY_PRINT) }}</pre>
@elseif ($type == \App\Core\Models\DynamicConfig::TYPE_DATETIME)
    {{ $value->format('d.m.Y h:i:s') }}
@elseif ($type == \App\Core\Models\DynamicConfig::TYPE_BOOLEAN)
    @if ($value)
        <i class="bi bi-check-square-fill text-success"></i>
    @else
        <i class="bi bi-x-square-fill text-danger"></i>
    @endif
@else
    {{ $value }}
@endif
