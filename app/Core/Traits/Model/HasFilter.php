<?php

namespace App\Core\Traits\Model;

use Str;
use Carbon\Carbon;
use App\Core\Dto\FilterDto;
use Illuminate\Database\Eloquent\Model;
use App\Core\Constants\Model\FilterConstants;
use Illuminate\Database\Eloquent\Builder;

/**
 * @mixin Model
 */
trait HasFilter
{
    public function initializeHasFilter(): void
    {
        if (!isset($this->filterable) && method_exists($this, 'filterable')) {
            $this->filterable = $this->filterable();
        }
    }

    /**
     * @param FilterDto[]|FilterDto|null $sort
     */
    public function scopeFilter(Builder $query, array|FilterDto|null $filter = null): Builder
    {
        if (is_null($filter) || empty($filter)) {
            return $query;
        }

        if ($filter instanceof FilterDto) {
            $filter = [$filter];
        }

        $possibleFilterableValues = $this->getAllFilterableValues();

        foreach ($filter as $filterDto) {
            if (in_array($filterDto->column(), $possibleFilterableValues)) {
                $column = $this->getFilterableColumn($filterDto->column());
                $clause = in_array($filterDto->clause(), FilterConstants::TYPES) ?
                    $filterDto->clause() :
                    FilterConstants::TYPE_EQUALS;
                $value = $filterDto->value();

                $scopeFilterMethod = 'scopeFilter' . ucfirst(Str::camel($column));
                $filterMethod = 'filter' . ucfirst(Str::camel($column));

                if (method_exists($this, $scopeFilterMethod)) {
                    $query->{$filterMethod}($clause, $value);
                } else {
                    $this->filterValueUsingTrait($query, $column, $clause, $value);
                }
            }
        }

        return $query;
    }

    private function getAllFilterableValues(): array
    {
        if (!isset($this->filterable) || !is_array($this->filterable)) {
            return [];
        }

        return array_merge(
            array_values($this->filterable),
            array_filter(
                array_keys($this->filterable),
                function ($item) {
                    return !is_numeric($item);
                }
            )
        );
    }

    private function getFilterableColumn(string $column): string
    {
        return $this->filterable[$column] ?? $column;
    }

    private function filterValueUsingTrait(
        Builder &$query,
        string $column,
        string $clause,
        string|array|int|null|Carbon $value
    ): void {
        $isRelation = method_exists($this, $column) ||
            str_contains($column, '.') ||
            str_contains($column, '-');

        if (!$isRelation) {
            $this->buildFilter($query, $column, $clause, $value);
            return;
        }

        $relation = $column;
        $column = 'id';

        if (str_contains($relation, '_')) {
            [$relation, $column] = explode('_', $relation);
        }

        $query->whereHas($relation, function (Builder $subQuery) use ($column, $clause, $value) {
            $this->buildFilter($subQuery, $column, $clause, $value);
        });
    }

    private function buildFilter(
        Builder &$query,
        string $column,
        string $clause,
        string|array|int|null|Carbon $value
    ): void {
        $column = Str::snake($column);

        if (
            !in_array($clause, [
                FilterConstants::TYPE_BETWEEN,
                FilterConstants::TYPE_IN
            ]) &&
            (
                (is_array($value) && $value[0] == '') ||
                (is_string($value) && $value == '')
            )
        ) {
            return;
        }

        switch ($clause) {
            case FilterConstants::TYPE_BETWEEN:
                $query->whereBetween($column, $value);
                break;
            case FilterConstants::TYPE_IN:
                $query->whereIn($column, $value);
                break;
            case FilterConstants::TYPE_LIKE:
                if (is_array($value)) {
                    $query->where($column, $clause, '%' . $value[0] . '%');
                } else {
                    $query->where($column, $clause, '%' . $value . '%');
                }
                break;
            default:
                if (is_null($value)) {
                    $query->whereNull($column, not: FilterConstants::TYPE_NOT_EQUALS === $clause);
                }

                $query->where($column, $clause, $value);

                break;
        }
    }
}
