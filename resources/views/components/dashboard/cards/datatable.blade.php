@php
    /**
     * @var string|null $name
     * @var App\Http\Types\Table\Column $columns
     * @var Illuminate\Database\Eloquent\Collection<Illuminate\Database\Eloquent\Model> $items
     * @var App\Http\Types\Datatable\Filter\Filter[] $filter
     **/

    $name = $name ?? null;
    $tableName = is_null($name) ? 'table' : "$name-table";
    $collapseId = is_null($name) ? 'filter-collapse' : "$name-filter-collapse";

    $searchName = method_exists($this, 'getSearchNamePath') ? $this->getSearchNamePath($name) : null;

    $search = isset($search) && $search;
    $filter = isset($filters) && !empty($filters);

    $hasAnyFilterValues = false;

    if ($filter) {
        foreach ($filters as $filterItem) {
            if ($filterItem->hasValue()) {
                $hasAnyFilterValues = true;
                break;
            }
        }
        $filterName = $this->constructFilterName($name);
        $filtersJson = json_encode(
            collect($filters)->mapWithKeys(
                fn($filterItem) => [
                    trim($filterItem->getFilterKey()) => [
                        'value' => $filterItem->getDto()?->value() ?? [],
                        'clause' => $filterItem->getDto()?->clause() ?? '',
                    ],
                ],
            ),
        );
    }

    $title = $title ?? null;
    $titleElement = $titleElement ?? 'h1';

@endphp

<div
    class="card"
    id="{{ $tableName }}"
>
    <div class="card-body">
        @if ($search || $filter || $title)
            <div class="pb-4">
                <div class="row justify-content-between align-items-start">
                    <div class="col-6">
                        @if (!is_null($title))
                            <{{ $titleElement }}>{{ $title }}</{{ $titleElement }}>
                        @endif
                    </div>
                    <div class="col-6">
                        <div class="d-flex justify-content-end">

                            @if ($filter)
                                <button
                                    class="btn btn-lg btn-outline-secondary"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#{{ $collapseId }}"
                                    type="button"
                                    aria-expanded="false"
                                >
                                    <i class="bi bi-funnel"></i>
                                    {{ __('datatable/filter.title') }}
                                </button>
                            @endif
                            @if ($search)
                                <div class="ms-2">
                                    <div class="input-group input-group-lg">
                                        <span class="input-group-text">
                                            <i class="bi bi-search"></i>
                                        </span>
                                        <input
                                            class="form-control"
                                            type="text"
                                            placeholder="{{ __('datatable/search.title') }}"
                                            wire:model.live.debounce.250ms="{{ $searchName }}"
                                        >
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                @if ($filter)
                    <div
                        class="collapse"
                        id="{{ $collapseId }}"
                        x-data='{filter: {!! $filtersJson !!}}'
                    >
                        <form x-on:submit.prevent="$wire.setFilter('{{ $name }}' , filter)">
                            <div class="mt-3 rounded border p-3">
                                <div class="row">
                                    @foreach ($filters as $filterItem)
                                        <div class="col-6 mb-3">
                                            {!! $filterItem->renderFilter() !!}
                                        </div>
                                    @endforeach
                                </div>
                                <div class="d-flex justify-content-end mt-3">
                                    <button
                                        class="btn btn-primary"
                                        type="submit"
                                    >
                                        {{ __('datatable/filter.submit') }}
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="fs-6 {{ $hasAnyFilterValues ? 'pb-2' : 'd-none' }}">
                        @foreach ($filters as $filterItem)
                            @if ($filterItem->hasValue())
                                <span class="badge text-bg-secondary">
                                    <div class="d-flex jusity-center align-items-center">
                                        <span> {!! $filterItem->renderSetValues() !!} </span>
                                        <button
                                            class="btn-close ms-2"
                                            type="button"
                                            aria-label="Close"
                                            wire:click="unsetFilter('{{ $name }}' , '{{ $filterItem->getFilterKey() }}')"
                                        ></button>
                                    </div>
                                </span>
                            @endif
                        @endforeach
                        <button
                            class="btn btn-link"
                            wire:click="resetFilter('{{ $name }}')"
                        >
                            {{ __('datatable/filter.reset') }}
                        </button>
                    </div>
                @endif
            </div>
        @endif
        <div class="overflow-x-auto">
            <table class="table-responsive table-hover table">
                <thead>
                    <tr>
                        @foreach ($columns as $column)
                            <th class="{{ $column->isSortable() ? 'p-0' : '' }}">
                                @if (!$column->isSortable())
                                    {{ $column->getTitle() }}
                                @else
                                    <button
                                        class="btn btn-th"
                                        type="button"
                                        wire:click="sortCycle('{{ $column->getSortableName() }}', {{ $name ? "'$name'" : $name }})"
                                    >
                                        <i class="bi bi-{{ $this->getIcon($column->getSortableName(), $name) }}"></i>
                                        <span>{{ $column->getTitle() }}</span>
                                    </button>
                                @endif
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="table-group-divider">
                    @foreach ($items as $item)
                        <tr>
                            @foreach ($columns as $column)
                                <td class="align-top">
                                    <div class="d-flex justify-content-{{ $column->getPosition() }}">
                                        {!! $column->render($item) !!}
                                    </div>
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <x-dashboard.pagination.paginate
            :paginator="$items"
            :target="$tableName"
        />
    </div>
</div>
