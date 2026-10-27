<?php

namespace App\Core\Traits\Livewire;

use App\Core\Dto\FilterDto;
use Livewire\Component;
use Illuminate\Support\Str;
use Livewire\WithPagination;
use InvalidArgumentException;
use App\Core\Constants\Model\FilterConstants;

/**
 * @mixin Component
 */
trait WithFilter
{
    use CheckTrait;

    public array $filter = [];
    private array $filterNames = [];

    public function queryStringWithFilter(): array
    {
        return collect($this->filter)
            ->mapWithKeys(function (array $filter, string|int $filterName) {
                return [
                    "filter.$filterName" => [
                        'history' => true,
                        'as' => $filterName,
                        'keep' => false
                    ]
                ];
            })->toArray();
    }

    public function renderedWithFilter(): void
    {
        $this->dispatch('reinitFlatpickr');
    }

    public function setFilter(?string $name = null, array $filter = []): void
    {
        $filterName = $this->constructFilterName($name);

        $beforeFilterMethod = 'updatingFilter';
        $afterFilterMethod = 'updatedFilter';

        $beforeMethod = 'updatingFilter' . ucfirst(Str::camel($filterName));
        $afterMethod = 'updatedFilter' . ucfirst(Str::camel($filterName));

        if (method_exists($this, $beforeFilterMethod)) {
            $this->{$beforeFilterMethod}();
        }

        if (method_exists($this, $beforeMethod)) {
            $this->{$beforeMethod}();
        }

        $this->handleFilter($name, $filter);

        if (method_exists($this, $afterFilterMethod)) {
            $this->{$afterFilterMethod}();
        }

        if (method_exists($this, $afterMethod)) {
            $this->{$afterMethod}();
        }

        if ($this->checkTrait(WithPagination::class)) {
            $page = method_exists($this, 'getPageName') ? $this->getPageName($name) : ($name ?? 'page');

            $this->resetPage($page);
        }
    }

    public function unsetFilter(?string $name = null, ?string $filterKey = null): void
    {

        $filterName = $this->constructFilterName($name);

        $beforeFilterMethod = 'updatingFilter';
        $afterFilterMethod = 'updatedFilter';

        $beforeMethod = 'updatingFilter' . ucfirst(Str::camel($filterName));
        $afterMethod = 'updatedFilter' . ucfirst(Str::camel($filterName));

        if (method_exists($this, $beforeFilterMethod)) {
            $this->{$beforeFilterMethod}();
        }

        if (method_exists($this, $beforeMethod)) {
            $this->{$beforeMethod}();
        }

        $filter = $this->filter[$filterName];
        unset($filter[$filterKey]);

        $this->handleFilter($name, $filter);

        if (method_exists($this, $afterFilterMethod)) {
            $this->{$afterFilterMethod}();
        }

        if (method_exists($this, $afterMethod)) {
            $this->{$afterMethod}();
        }

        if ($this->checkTrait(WithPagination::class)) {
            $page = method_exists($this, 'getPageName') ? $this->getPageName($name) : ($name ?? 'page');

            $this->resetPage($page);
        }
    }

    public function resetFilter(?string $name = null): void
    {

        $filterName = $this->constructFilterName($name);

        $beforeFilterMethod = 'updatingFilter';
        $afterFilterMethod = 'updatedFilter';

        $beforeMethod = 'updatingFilter' . ucfirst(Str::camel($filterName));
        $afterMethod = 'updatedFilter' . ucfirst(Str::camel($filterName));

        if (method_exists($this, $beforeFilterMethod)) {
            $this->{$beforeFilterMethod}();
        }

        if (method_exists($this, $beforeMethod)) {
            $this->{$beforeMethod}();
        }

        $filter = $this->filter[$filterName] = [];
        $filter = $this->filter[$filterName];

        $this->handleFilter($name, $filter);

        if (method_exists($this, $afterFilterMethod)) {
            $this->{$afterFilterMethod}();
        }

        if (method_exists($this, $afterMethod)) {
            $this->{$afterMethod}();
        }

        if ($this->checkTrait(WithPagination::class)) {
            $page = method_exists($this, 'getPageName') ? $this->getPageName($name) : ($name ?? 'page');

            $this->resetPage($page);
        }
    }

    protected function addFilter(?string $name = null): void
    {
        $filterName = $this->constructFilterName($name, true);

        $this->filter[$filterName] = [];
        $this->filterNames[] = $name;
    }

    protected function getFilterDtos(?string $name = null): array
    {
        $filterName = $this->constructFilterName($name);
        $dtos = [];

        foreach ($this->filter[$filterName] as $column => $params) {
            $dtos[] = FilterDto::make($column, $params['value'], $params['clause']);
        }

        return $dtos;
    }

    protected function getFilterDto(
        string $column,
        ?string $name = null
    ): ?FilterDto {
        $filterName = $this->constructFilterName($name);

        if (!isset($this->filter[$filterName][$column])) {
            return null;
        }

        $params = $this->filter[$filterName][$column];

        return FilterDto::make($column, $params['value'], $params['clause']);
    }

    protected function prepareFilterDto(
        string $column,
        ?string $name = null
    ): ?FilterDto {
        $filterName = $this->constructFilterName($name);

        $this->toFilters[$filterName][$column] = [
            'value' => [],
            'clause' => ''
        ];

        return $this->getFilterDto($column, $name);
    }

    private function handleFilter(
        string $filterName,
        array $filter
    ): void {
        $filterName = $this->constructFilterName($filterName);

        $filterKeys = array_keys($filter);

        $alreadyFilteredFilterKeys = array_keys($this->filter[$filterName]);

        $unsetableKeys = array_diff($alreadyFilteredFilterKeys, $filterKeys);

        foreach ($unsetableKeys as $key) {
            unset($this->filter[$filterName][$key]);
        }

        foreach ($filter as $key => $value) {
            if (!isset($value['value']) || empty($value['value'])) {
                continue;
            }

            if (!isset($value['clause'])) {
                $value['clause'] = FilterConstants::TYPE_EQUALS;
            }
            $this->filter[$filterName][$key] = $value;
        }
    }

    private function constructFilterName(?string $name = null, bool $force = false): string
    {
        $filterUrlName = $this->filterUrlName ?? 'filter';

        if ($force || in_array($name, $this->filterNames)) {
            return is_null($name) || $name === '' ? $filterUrlName : "$name-$filterUrlName";
        }

        throw new InvalidArgumentException("$name is not a valid filter");
    }
}
