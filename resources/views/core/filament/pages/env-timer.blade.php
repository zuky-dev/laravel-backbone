<div
    wire:key="env-timer-{{ $to }}"
    class="text-sm text-gray-500 dark:text-gray-400"
>
    {{ $label }}
    <strong class="text-danger-600 dark:text-danger-400">
        <x-dashboard.general.timer
            :format="$format"
            :to="$to"
            on-expire="() => $wire.lock()"
        />
    </strong>
</div>
