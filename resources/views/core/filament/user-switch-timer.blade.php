@use('Filament\Support\Icons\Heroicon')
@php($elapsed = max(0, (int) $since->diffInSeconds(now())))

{{-- How long the super admin is switched, next to the picture in the top bar. The time is counted from the server, the clock of the device does not have to be right. --}}
<div
    wire:key="user-switch-timer-{{ $since->timestamp }}"
    x-data="{
        startedAt: Date.now() - {{ $elapsed }} * 1000,
        now: Date.now(),
        timer: null,
        init() {
            this.timer = setInterval(() => (this.now = Date.now()), 1000)
        },
        destroy() {
            clearInterval(this.timer)
        },
        get time() {
            const seconds = Math.max(0, Math.floor((this.now - this.startedAt) / 1000))

            return [Math.floor(seconds / 3600), Math.floor(seconds / 60) % 60, seconds % 60]
                .map((part) => String(part).padStart(2, '0'))
                .join(':')
        },
    }"
    title="{{ $title }}"
    class="fi-user-switch-timer"
>
    <x-filament::badge color="warning" size="lg" :icon="Heroicon::ArrowsRightLeft">
        <span class="sr-only">{{ $title }}</span>
        <span x-text="time" role="timer" aria-live="off">{{ sprintf('%02d:%02d:%02d', intdiv($elapsed, 3600), intdiv($elapsed, 60) % 60, $elapsed % 60) }}</span>
    </x-filament::badge>
</div>
