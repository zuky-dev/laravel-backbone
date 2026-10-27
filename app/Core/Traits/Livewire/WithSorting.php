<?php

namespace App\Core\Traits\Livewire;

use App\Core\Dto\SortDto;
use Livewire\Component;
use Illuminate\Support\Str;
use Livewire\WithPagination;
use InvalidArgumentException;
use App\Core\Constants\Model\SortConstants;

/**
 * @mixin Component
 */
trait WithSorting
{
    use CheckTrait;

    public array $sort = [];
    private array $sortNames = [];

    public function queryStringWithSorting(): array
    {
        return collect($this->sort)
            ->mapWithKeys(function (array $sort, string|int $sortName) {
                return [
                    "sort.$sortName" => [
                        'history' => true,
                        'as' => $sortName,
                        'keep' => false
                    ]
                ];
            })->toArray();
    }

    public function sortCycle(string $column, ?string $name = null): void
    {
        $sortName = $this->constructSortName($name);

        $direction = !isset($this->sort[$sortName][$column]) ?
            null :
            $this->sort[$sortName][$column];

        match ($direction) {
            SortConstants::TYPE_ASC => $this->sortDesc($column, $name),
            SortConstants::TYPE_DESC => $this->unsort($column, $name),
            default => $this->sortAsc($column, $name)
        };
    }

    public function sortAsc(string $column, ?string $name = null): void
    {
        $this->setSort($column, SortConstants::TYPE_ASC, $name);
    }

    public function sortDesc(string $column, ?string $name = null): void
    {
        $this->setSort($column, SortConstants::TYPE_DESC, $name);
    }

    public function unsort(string $column, ?string $name = null): void
    {
        $this->setSort($column, null, $name);
    }

    public function setSort(string $column, ?string $direction = null, ?string $name = null): void
    {
        $sortName = $this->constructSortName($name);

        $beforeSortMethod = 'updatingSort';
        $afterSortMethod = 'updatedSort';

        $beforeMethod = 'updatingSort' . ucfirst(Str::camel($sortName)) . ucfirst(Str::camel($column));
        $afterMethod = 'updatedSort' . ucfirst(Str::camel($sortName)) . ucfirst(Str::camel($column));

        if (method_exists($this, $beforeSortMethod)) {
            $this->{$beforeSortMethod}();
        }

        if (method_exists($this, $beforeMethod)) {
            $this->{$beforeMethod}();
        }

        $this->handleSort($column, $sortName, $direction);

        if (method_exists($this, $afterSortMethod)) {
            $this->{$afterSortMethod}();
        }

        if (method_exists($this, $afterMethod)) {
            $this->{$afterMethod}();
        }

        if ($this->checkTrait(WithPagination::class)) {
            $page = method_exists($this, 'getPageName') ? $this->getPageName($name) : ($name ?? 'page');

            $this->resetPage($page);
        }
    }

    public function getIcon(string $column, ?string $name = null): string
    {
        $sortName = $this->constructSortName($name);

        if (!isset($this->sort[$sortName][$column])) {
            return 'list';
        }

        return match ($this->sort[$sortName][$column]) {
            SortConstants::TYPE_ASC => 'sort-down-alt',
            SortConstants::TYPE_DESC => 'sort-down',
            default => 'list'
        };
    }

    protected function addSort(?string $name = null): void
    {
        $sortName = $this->constructSortName($name, true);

        $this->sort[$sortName] = [];
        $this->sortNames[] = $name;
    }

    protected function getSortDtos(?string $name = null): array
    {
        $sortName = $this->constructSortName($name);
        $dtos = [];

        foreach ($this->sort[$sortName] as $column => $direction) {
            $dtos[] = SortDto::make($column, $direction);
        }

        return $dtos;
    }

    private function handleSort(string $column, string $sortName, ?string $direction): void
    {
        if (is_null($direction)) {
            if (!isset($this->sort[$sortName][$column])) {
                return;
            }

            unset($this->sort[$sortName][$column]);

            return;
        }

        if (in_array($direction, SortConstants::TYPES)) {
            $this->sort[$sortName][$column] = $direction;
        }
    }

    private function constructSortName(?string $name = null, bool $force = false): string
    {
        $sortUrlName = $this->sortUrlName ?? 'sort';

        if ($force || in_array($name, $this->sortNames)) {
            return is_null($name) ? $sortUrlName : "$name-$sortUrlName";
        }

        throw new InvalidArgumentException("$name is not a valid sort");
    }
}
