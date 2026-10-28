<div class="d-flex justify-content-between {{ $class ?? ''}}">
    <a class="btn btn-outline-secondary"
        href="{{ route("$route.index", $parameters ?? []) }}"
        wire:navigate
    >
        <i class="bi bi-list me-2"></i>
        <span>{{ __('pagination.switcher.index') }}</span>
    </a>
    <div  class="btn-group">
        @php
            $modelSwitch = $model->getModelSwitch()
        @endphp
        @isset($modelSwitch['previous'])
            <a class="btn btn-outline-secondary"
                href="{{ route("$route.show", array_merge(
                    $parameters ?? [],
                    [$modelSwitch['previous']]
                )) }}"
                wire:navigate
            >
                <i class="bi bi-chevron-left me-2"></i>
                <span>{{ __('pagination.previous') }}</span>
            </a>
        @endisset
        @isset($modelSwitch['next'])
            <a class="btn btn-outline-secondary"
                href="{{ route("$route.show", array_merge(
                        $parameters ?? [],
                        [$modelSwitch['next']]
                    )) }}"
                wire:navigate
            >
                <span>{{ __('pagination.next') }}</span>
                <i class="bi bi-chevron-right ms-2"></i>
            </a>
        @endisset
    </div>
</div>