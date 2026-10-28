@php
    /**
     * @var \App\Http\Types\Nav\NavGroup $item
     **/
@endphp

@if ($item->getRule() !== null || auth()->user()->can($item->getRule()))
    <li class="sidebar-header">{{ $item->getName() }}</li>
    @foreach ($item->getChildren() as $childItem)
        <x-dynamic-component
            :component="'dashboard.sidebar.' . $childItem->getType()"
            :item="$childItem"
        />
    @endforeach
@endif
