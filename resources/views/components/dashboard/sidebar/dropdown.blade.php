@php
    /**
     * @var \App\Http\Types\Nav\NavDropdown $item
     **/

    $dropdownId = uniqid(Str::snake($item->getName()));
@endphp

@if ($item->getRule() !== null || auth()->user()->can($item->getRule()))
    <li
        class="sidebar-item"
        style="{{ isset($child) ? 'padding-left: ' . $child * 2 . 'rem' : '' }}"
    >
        <a
            class="sidebar-link d-flex justify-content-between {{ request()->is($item->getLike()) ? '' : 'collapsed' }}"
            data-bs-target="#{{ Str::snake($dropdownId) }}"
            data-bs-toggle="collapse"
            aria-expanded="{{ request()->is($item->getLike()) ? 'true' : 'false' }}"
        >
            <span>
                @if ($item->getIcon() !== null)
                    <i class="align-middle bi bi-{{ $item->getIcon() }}"></i>
                @endif
                <span>
                    {{ $item->getName() }}
                </span>
            </span>
            <i class="align-middle me-1 bi bi-chevron-down"></i>
        </a>

        <ul
            id="{{ $dropdownId }}"
            class="sidebar-dropdown list-unstyled collapse {{ request()->is($item->getLike()) ? 'show' : '' }}"
            data-bs-parent="#sidebar"
        >
            @foreach ($item->getChildren() as $childItem)
                <x-dynamic-component :component="'sidebar.' . $childItem->getType()"
                    :item="$childItem"
                    :child="isset($child) ? $child + 1 : 1"
                />
            @endforeach
        </ul>
    </li>
@endif
