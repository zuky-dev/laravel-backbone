<?php

namespace App\Core\Traits\Livewire;

use Illuminate\Support\Str;
use InvalidArgumentException;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * @mixin Component
 */
trait WithSearch
{
    use CheckTrait;

    public array $search = [];
    private array $searchNames = [];

    public function queryStringWithSearch(): array
    {
        return collect($this->search)
            ->mapWithKeys(function (?string $search, string|int|null $searchName) {
                return [
                    "search.$searchName" => [
                        'history' => true,
                        'as' => $searchName,
                        'keep' => false,
                        'except' => '',
                    ]
                ];
            })->toArray();
    }

    public function updatingSearch(): void
    {
        foreach ($this->searchNames as $name) {
            if ($this->checkTrait(WithPagination::class)) {
                $page = method_exists($this, 'getPageName') ? $this->getPageName($name) : ($name ?? 'page');

                $this->resetPage($page);
            }
        }
    }

    public function search(?string $searchString, ?string $name = null): void
    {
        $searchName = $this->constructSearchName($name);

        $beforeSearchMethod = 'updatingSearch';
        $afterSearchMethod = 'updatedSearch';

        $beforeMethod = 'updating' . ucfirst(Str::camel($searchName));
        $afterMethod = 'updated' . ucfirst(Str::camel($searchName));

        if (method_exists($this, $beforeSearchMethod)) {
            $this->{$beforeSearchMethod}();
        }

        if (method_exists($this, $beforeMethod)) {
            $this->{$beforeMethod}();
        }

        $this->handleSearch($searchString, $searchName);

        if (method_exists($this, $afterSearchMethod)) {
            $this->{$afterSearchMethod}();
        }

        if (method_exists($this, $afterMethod)) {
            $this->{$afterMethod}();
        }

        if ($this->checkTrait(WithPagination::class)) {
            $page = method_exists($this, 'getPageName') ? $this->getPageName($name) : ($name ?? 'page');

            $this->resetPage($page);
        }
    }

    public function getSearchNamePath(?string $name = null): string
    {
        $searchName = $this->constructSearchName($name);

        return "search.$searchName";
    }

    protected function addSearch(?string $name = null): void
    {
        $searchName = $this->constructSearchName($name, true);

        $this->search[$searchName] = null;
        $this->searchNames[] = $name;
    }

    protected function getSearch(?string $name = null): ?string
    {
        $searchName = $this->constructSearchName($name);

        return $this->search[$searchName];
    }

    private function handleSearch(?string $searchString, string $searchName): void
    {
        $this->search[$searchName] = $searchString;
    }

    private function constructSearchName(?string $name = null, bool $force = false): string
    {
        $searchUrlName = $this->searchUrlName ?? 'search';

        if ($force || in_array($name, $this->searchNames)) {
            return is_null($name) ? $searchUrlName : "$name-$searchUrlName";
        }

        throw new InvalidArgumentException("$name is not a valid search");
    }
}
