{{-- First in the sidebar: the web itself, in a new tab, so a change can be checked where the visitors see it. --}}
<x-filament::button
    tag="a"
    :href="route('home')"
    target="_blank"
    rel="noopener"
    color="primary"
    :icon="\Filament\Support\Icons\Heroicon::ArrowTopRightOnSquare"
    icon-position="after"
>
    {{ __('navigation.admin.links.frontend') }}
</x-filament::button>
