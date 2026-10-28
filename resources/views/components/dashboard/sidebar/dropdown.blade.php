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
                    <i class="bi bi-{{ $item->getIcon() }} align-middle"></i>
                @endif
                <span>
                    {{ $item->getName() }}
                </span>
            </span>
            <i class="bi bi-chevron-down me-1 align-middle"></i>
        </a>

        <ul
            id="{{ $dropdownId }}"
            class="sidebar-dropdown list-unstyled {{ request()->is($item->getLike()) ? 'show' : '' }} collapse"
            data-bs-parent="#sidebar"
        >
            @foreach ($item->getChildren() as $childItem)
                <x-dynamic-component
                    :component="'dashboard.sidebar.' . $childItem->getType()"
                    :item="$childItem"
                    :child="isset($child) ? $child + 1 : 1"
                />
            @endforeach
        </ul>
    </li>
@endif
