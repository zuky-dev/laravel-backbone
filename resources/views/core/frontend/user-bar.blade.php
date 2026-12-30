{{-- The styles are loaded here, so a visitor who is not signed in does not download them --}}
{{ $panel->getFontHtml() }}
@vite('resources/css/frontend/user-bar.css')

<style>
    .user-bar {
        @foreach ($colors as $name => $shades)
            @foreach ($shades as $shade => $color)
                --{{ $name }}-{{ $shade }}: {{ $color }};
            @endforeach
        @endforeach
    }
</style>

<div
    id="user-bar"
    class="user-bar"
    role="region"
    lang="{{ $locale }}"
    aria-label="{{ __('navigation.user_bar.label', locale: $locale) }}"
    style="--user-bar-font: '{{ $panel->getFontFamily() }}'"
>
    <div class="user-bar-user">
        <x-filament::avatar :src="$avatarUrl" alt="" size="sm" />
        <span class="user-bar-label">{{ __($isSwitched ? 'user_switch.signed_in' : 'navigation.user_bar.signed_in', locale: $locale) }}</span>
        <span class="user-bar-name">{{ $user->name }}</span>
    </div>

    {{-- Place for the notification icons --}}
    <div class="user-bar-actions">
        @if ($isSwitched)
            <form method="post" action="{{ route('user-switch.stop') }}">
                @csrf
                <x-filament::button
                    type="submit"
                    color="gray"
                    size="sm"
                    :icon="\Filament\Support\Icons\Heroicon::ArrowUturnLeft"
                >
                    {{ __('user_switch.stop', locale: $locale) }}
                </x-filament::button>
            </form>
        @endif

        @if ($user->canAccessPanel($panel))
            <x-filament::button
                tag="a"
                :href="$panel->getUrl()"
                size="sm"
                :icon="\Filament\Support\Icons\Heroicon::Cog6Tooth"
            >
                {{ __('navigation.user_bar.admin', locale: $locale) }}
            </x-filament::button>
        @endif
    </div>
</div>

{{-- The theme chosen in the administration, Filament keeps it in the browser. Only the bar gets the `dark` class, not the website. --}}
<script>
    (() => {
        const bar = document.getElementById('user-bar')
        const system = window.matchMedia('(prefers-color-scheme: dark)')

        const applyTheme = () => {
            const theme = localStorage.getItem('filament:theme:mode') ?? @js($panel->getDefaultThemeMode()->value)

            bar.classList.toggle('dark', theme === 'dark' || (theme === 'system' && system.matches))
        }

        applyTheme()

        // Changed in another tab or in the system
        window.addEventListener('storage', applyTheme)
        system.addEventListener('change', applyTheme)
    })()
</script>
