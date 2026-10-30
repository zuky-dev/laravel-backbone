<?php

namespace App\Core\Http\Types\Datatable\Filter;

use Carbon\Carbon;
use App\Core\Dto\FilterDto;
use Illuminate\Contracts\View\View;
use Illuminate\Contracts\View\Factory;
use App\Core\Constants\Model\FilterConstants;

class CheckboxFilter extends Filter
{
    public function renderSetValues(): string
    {
        return $this->title;
    }

    public function renderFilter(): string|View|Factory
    {
        return view('components.dashboard.filter.check', [
            'title' => $this->title,
            'key' => $this->filterKey,
        ]);
    }

    protected function castValue(?FilterDto $dto): void
    {
        $value = $dto?->value();

        if (!$value) {
            $this->value = null;
            return;
        }

        if (is_array($value) && count($value) > 0) {
            $value = true;
        }

        $this->value = $value;
    }

    protected function setDefaultDto(): void
    {
        $this->dto = FilterDto::make(
            $this->filterKey,
            null,
            FilterConstants::TYPE_EQUALS,
        );
    }
}
