<?php

namespace App\Core\Traits\Model;

use Str;
use App\Core\Dto\SortDto;
use App\Core\Constants\Model\SortConstants;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

/**
 * @mixin Model
 * @property string|null $defaultSortColumn
 * @property string|null $defaultSortDirection
 * @property string[]|null $sortable
 */
trait HasSort
{
    public function initializeHasSort(): void
    {
        if (!isset($this->sortable) && method_exists($this, 'sortable')) {
            $this->sortable = $this->sortable();
        }
    }

    /**
     * @param SortDto[]|SortDto|null $sort
     */
    public function scopeSort(Builder $query, array|SortDto|null $sort = null): Builder
    {
        if (is_null($sort) || empty($sort)) {
            return $this->scopeDefaultSort($query);
        }

        if ($sort instanceof SortDto) {
            $sort = [$sort];
        }

        $possibleSortableValues = $this->getAllSortableValues();

        foreach ($sort as $sortDto) {
            if (in_array($sortDto->column(), $possibleSortableValues)) {
                $column = $this->getSortableColumn($sortDto->column());
                $direction = in_array($sortDto->direction(), SortConstants::TYPES) ?
                    $sortDto->direction() :
                    SortConstants::TYPE_ASC;

                $scopeOrderMethod = 'scopeOrder' . ucfirst(Str::camel($column));
                $orderMethod = 'order' . ucfirst(Str::camel($column));

                if (method_exists($this, $scopeOrderMethod)) {
                    $query->{$orderMethod}($direction);
                } else {
                    $query->orderBy(Str::snake($column), $direction);
                }
            }
        }

        return $query;
    }

    public function scopeDefaultSort(Builder $query): Builder
    {
        return $query->orderBy(
            $this->defaultSortColumn ?? 'id',
            $this->defaultSortDirection ?? SortConstants::TYPE_ASC
        );
    }

    private function getAllSortableValues(): array
    {
        if (!isset($this->sortable)) {
            return [];
        }

        return array_merge(
            array_values($this->sortable),
            array_filter(
                array_keys($this->sortable),
                function ($item) {
                    return !is_numeric($item);
                }
            )
        );
    }

    private function getSortableColumn(string $column): string
    {
        return $this->sortable[$column] ?? $column;
    }
}
