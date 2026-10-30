<?php

namespace App\Core\Http\Types\Datatable\Filter;

use Carbon\Carbon;
use App\Core\Dto\FilterDto;
use Illuminate\Contracts\View\View;
use Illuminate\Contracts\View\Factory;
use App\Core\Constants\Model\FilterConstants;

class DateBetweenFilter extends Filter
{
    public function renderSetValues(): string
    {
        return $this->title . ': ' .
            ($this->value['from']?->format('d.m.Y') ?? 'N\A') . ' - ' .
            ($this->value['to']?->format('d.m.Y') ?? 'N\A');
    }

    public function renderFilter(): string|View|Factory
    {
        return view('components.dashboard.filter.date-between', [
            'title' => $this->title,
            'key' => $this->filterKey
        ]);
    }

    protected function castValue(?FilterDto $dto): void
    {
        $value = $dto?->value();
        if (!$value) {
            $this->value = null;
            return;
        }

        $values = [
            'from' => null,
            'to' => null
        ];

        if (is_array($value) && count($value) >= 2) {
            $values['from'] = isset($value[0]) ? Carbon::parse($value[0]) : null;
            $values['to'] = isset($value[1]) ? Carbon::parse($value[1]) : null;
        }

        $this->value = $values;
    }

    protected function setDefaultDto(): void
    {
        $this->dto = FilterDto::make(
            $this->filterKey,
            null,
            FilterConstants::TYPE_BETWEEN,
        );
    }
}
