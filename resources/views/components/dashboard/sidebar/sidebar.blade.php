@php
    /**
     * @var \App\Http\Types\Nav\NavItem[] $menu
     **/
    $menu = \App\Navigation\Constants\Admin\NavigationConstants::navigation();
@endphp

<ul class="sidebar-nav">
    @foreach ($menu as $item)
        <x-dynamic-component
            :component="'dashboard.sidebar.' . $item->getType()"
            :item="$item"
        />
    @endforeach
</ul>
