<?php

namespace App\Core\Traits\Livewire;

use App\Core\Livewire\Component;
use Livewire\WithPagination;
use App\Core\Services\BaseService;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * @mixin Component
 */
trait WithDatatable
{
    use WithPagination;
    use WithSorting;
    use WithSearch;
    use WithFilter;

    protected string $sortUrlName = 'sort';
    protected string $searchUrlName = 'search';
    protected string $filterUrlName = 'filter';
    protected string $pageUrlName = 'page';

    /**
     * @param string|string[]|null $name
     */
    protected function initDatatables(string|array|null $name = null): void
    {
        if (is_null($name) || empty($name)) {
            $this->initDatatableName();
            return;
        }

        if (!is_array($name)) {
            $name = [$name];
        }

        foreach ($name as $nameEntry) {
            $this->initDatatableName($nameEntry);
        }
    }

    protected function getDatatableData(BaseService $service, ?string $name = null): LengthAwarePaginator
    {
        return $service->all(
            sort: $this->getSortDtos($name),
            search: $this->getSearch($name),
            filter: $this->getFilterDtos($name),
            paginate: true,
            pageName: $this->getPageName($name)
        );
    }

    private function initDatatableName(?string $name = null): void
    {
        $this->addSort($name);
        $this->addSearch($name);
        $this->addFilter($name);
    }

    protected function getPageName(?string $name): string
    {
        return $name ? $name . '-' . $this->pageUrlName : $this->pageUrlName;
    }
}
