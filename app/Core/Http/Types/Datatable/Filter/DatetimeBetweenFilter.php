<?php

namespace App\Core\Http\Types\Datatable\Filter;

use Illuminate\Contracts\View\View;
use Illuminate\Contracts\View\Factory;

class DatetimeBetweenFilter extends DateBetweenFilter
{
    public function renderSetValues(): string
    {
        return $this->title . ': ' .
            ($this->value['from']?->format('h:i:s d.m.Y') ?? 'N\A') . ' - ' .
            ($this->value['to']?->format('h:i:s d.m.Y') ?? 'N\A');
    }

    public function renderFilter(): string|View|Factory
    {
        return view('components.dashboard.filter.date-between', [
            'title' => $this->title,
            'key' => $this->filterKey
        ]);
    }
}
