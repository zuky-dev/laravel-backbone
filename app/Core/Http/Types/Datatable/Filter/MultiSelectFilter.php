<?php

namespace App\Core\Http\Types\Datatable\Filter;

use Carbon\Carbon;
use App\Core\Dto\FilterDto;
use Illuminate\Contracts\View\View;
use Illuminate\Contracts\View\Factory;

class MultiSelectFilter extends Filter
{
    public function renderSetValues(): string
    {
        $textValues = [];
        foreach ($this->value as $value) {
            $textValues[] = $this->mapping[$value];
        }

        return $this->title . ': ' . ' ' . (empty($textValues) ? 'N\A' : implode(', ', $textValues));
    }

    public function renderFilter(): string|View|Factory
    {
        return view('components.dashboard.filter.multi-select', [
            'title' => $this->title,
            'key' => $this->filterKey,
            'clause' => $this->clause,
            'mapping' => $this->mapping
        ]);
    }

    protected function castValue(?FilterDto $dto): void
    {
        $value = $dto?->value();

        if (!$value) {
            $this->value = null;
            return;
        }

        if (!is_array($value) || count($value) == 0) {
            $value = [];
        }

        $this->value = $value;
    }
}
