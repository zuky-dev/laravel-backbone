@if ($paginator instanceof Illuminate\Pagination\LengthAwarePaginator)
    @php
        $firstPage = 1;
        $lastPage = $paginator->lastPage();
        $current = $paginator->currentPage();
        $range = config('paginator.range');

        $rangeDown = $current - $range < $firstPage ? $firstPage : $current - $range;
        $rangeUp = $current + $range > $lastPage ? $lastPage : $current + $range;

        $range = $paginator->getUrlRange($rangeDown, $rangeUp);
    @endphp

    <div
        class="d-flex justify-content-between align-items-center mt-5"
        x-data="{
            scrollIntoView() {
                var element = {{ $target }}
                var headerOffset = 60
                var elementPosition = element.getBoundingClientRect().top
                var offsetPosition = elementPosition + window.pageYOffset - headerOffset
        
                window.scrollTo({
                    top: offsetPosition,
                    behavior: 'smooth'
                })
            }
        }"
    >
        <span>
            @if ($paginator->total() > 0)
                {{ __('pagination.results') }} {{ $paginator->firstItem() }} {{ __('pagination.to') }}
                {{ $paginator->lastItem() }} {{ __('pagination.of') }} {{ $paginator->total() }}
            @else
                {{ __('pagination.none') }}
            @endif
        </span>


        @if ($paginator->total() > 0)
            <div class="d-flex align-items-center">
                @if (!$paginator->onFirstPage())
                    <div class="btn-group me-1">
                        @if ($current > 2)
                            <button
                                type="button"
                                class="btn btn-outline-secondary"
                                wire:click="gotoPage({{ 1 }}, '{{ $paginator->getPageName() }}')"
                                x-on:click="scrollIntoView"
                            >
                                <i class="bi bi-chevron-double-left"></i>
                            </button>
                        @endif
                        <button
                            type="button"
                            class="btn btn-outline-secondary"
                            wire:click="previousPage('{{ $paginator->getPageName() }}')"
                            x-on:click="scrollIntoView"
                        >
                            <i class="bi bi-chevron-left"></i>
                        </button>
                    </div>
                @endif
                <div class="btn-group">
                    @if ($rangeDown !== 1)
                        <button
                            type="button"
                            class="btn btn--outline-secondary"
                            disabled
                        >
                            <i class="bi bi-three-dots"></i>
                        </button>
                    @endif
                    @foreach ($range as $page => $url)
                        @if ($current == $page)
                            <button
                                type="button"
                                class="btn btn-secondary"
                                disabled
                            >
                                {{ $page }}
                            </button>
                        @else
                            <button
                                type="button"
                                class="btn btn-outline-secondary"
                                wire:click="gotoPage({{ $page }}, '{{ $paginator->getPageName() }}')"
                                x-on:click="scrollIntoView"
                            >
                                {{ $page }}
                            </button>
                        @endif
                    @endforeach
                    @if ($rangeUp !== $lastPage)
                        <button
                            type="button"
                            class="btn btn--outline-secondary"
                            disabled
                        >
                            <i class="bi bi-three-dots"></i>
                        </button>
                    @endif
                </div>
                @if (!$paginator->onLastPage())
                    <div class="btn-group ms-1">
                        <button
                            type="button"
                            class="btn btn-outline-secondary"
                            wire:click="nextPage('{{ $paginator->getPageName() }}')"
                            x-on:click="scrollIntoView"
                        >
                            <i class="bi bi-chevron-right"></i>
                        </button>
                        @if ($current < $lastPage - 1)
                            <button
                                type="button"
                                class="btn btn-outline-secondary"
                                wire:click="gotoPage({{ $lastPage }}, '{{ $paginator->getPageName() }}')"
                                x-on:click="scrollIntoView"
                            >
                                <i class="bi bi-chevron-double-right"></i>
                            </button>
                        @endif
                    </div>
                @endif
            </div>
        @endif
    </div>
@endif
