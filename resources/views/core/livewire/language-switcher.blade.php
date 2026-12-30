@use('Filament\Support\Enums\IconSize')
@use('Filament\Support\Icons\Heroicon')

{{-- Part of the user menu: pills in the style of the theme switcher, more languages than fit there are in a submenu --}}
<div>
    @if (count($languages) > $maxPills)
        <x-filament::dropdown placement="bottom-end" max-height="20rem">
            <x-slot name="trigger">
                <x-filament::dropdown.list.item :icon="Heroicon::Language" :aria-label="__('languages.switch')">
                    <span class="fi-language-switcher-current">
                        {{ $languages[$current] ?? strtoupper($current) }}

                        <x-filament::icon :icon="Heroicon::ChevronDown" :size="IconSize::Small" />
                    </span>
                </x-filament::dropdown.list.item>
            </x-slot>

            <x-filament::dropdown.list class="fi-language-switcher-list">
                @foreach ($languages as $code => $name)
                    <x-filament::dropdown.list.item
                        wire:key="language-{{ $code }}"
                        wire:click="change('{{ $code }}')"
                        :color="$code === $current ? 'primary' : 'gray'"
                        :aria-current="$code === $current ? 'true' : null"
                        :disabled="$code === $current"
                    >
                        {{ $name }}
                    </x-filament::dropdown.list.item>
                @endforeach
            </x-filament::dropdown.list>
        </x-filament::dropdown>
    @elseif (count($languages) > 1)
        <div role="group" aria-label="{{ __('languages.switch') }}" class="fi-language-switcher">
            @foreach ($languages as $code => $name)
                <button
                    wire:key="language-{{ $code }}"
                    wire:click="change('{{ $code }}')"
                    wire:loading.attr="disabled"
                    type="button"
                    role="menuitemradio"
                    tabindex="-1"
                    aria-label="{{ $name }}"
                    aria-checked="{{ $code === $current ? 'true' : 'false' }}"
                    title="{{ $name }}"
                    @disabled($code === $current)
                    @class(['fi-language-switcher-btn', 'fi-active' => $code === $current])
                >
                    {{ strtoupper($code) }}
                </button>
            @endforeach
        </div>
    @endif
</div>
