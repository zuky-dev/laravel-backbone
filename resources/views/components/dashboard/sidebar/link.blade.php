@php
    /**
     * @var \App\Http\Types\Nav\NavLink $item
     **/

    $isActive = !empty($item->getArgs()) ?
        url()->current() == route($item->getRoute(), $item->getArgs()) :
        request()->route()->getName() == $item->getRoute();
@endphp

@if ($item->getRule() !== null || auth()->user()->can($item->getRule()))
    <li
        class="sidebar-item {{ $isActive ? 'active' : '' }}"
        style="{{ isset($child) ? 'padding-left: ' . $child . 'rem' : '' }}"
    >
        <a
            class="sidebar-link"
            href="{{ route($item->getRoute(), $item->getArgs()) }}"
            wire:navigate
        >
            @if ($item->getIcon() !== null)
                <i class="align-middle bi bi-{{ $item->getIcon() }}"></i>
            @endif
            {{ $item->getName() }}
        </a>
    </li>
@endif
