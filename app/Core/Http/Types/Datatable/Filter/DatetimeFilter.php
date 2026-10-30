<?php

namespace App\Core\Http\Types\Datatable\Filter;

use Illuminate\Contracts\View\View;
use Illuminate\Contracts\View\Factory;
use App\Core\Constants\Model\FilterConstants;

class DatetimeFilter extends DateFilter
{
    public function renderSetValues(): string
    {
        $clauseText = '';
        if (
            !in_array(
                $this->clause,
                [FilterConstants::TYPE_EQUALS]
            )
        ) {
            $clauseText = $this->clauseTranslation();
        }

        return $this->title . ': ' . $clauseText . ' ' . ($this->value?->format('h:i:s d.m.Y') ?? 'N\A');
    }

    public function renderFilter(): string|View|Factory
    {
        return view('components.dashboard.filter.datetime', [
            'title' => $this->title,
            'key' => $this->filterKey,
            'clause' => $this->clause,
        ]);
    }
}
