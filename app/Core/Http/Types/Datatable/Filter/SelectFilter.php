<?php

namespace App\Core\Http\Types\Datatable\Filter;

use Carbon\Carbon;
use App\Core\Dto\FilterDto;
use Illuminate\Contracts\View\View;
use Illuminate\Contracts\View\Factory;
use App\Core\Constants\Model\FilterConstants;

class SelectFilter extends Filter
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

        return $this->title . ': ' . $clauseText . ' ' . ($this->mapping[$this->value] ?? 'N\A');
    }

    public function renderFilter(): string|View|Factory
    {
        return view('components.dashboard.filter.select', [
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

        if (is_array($value) && count($value) > 0) {
            $value = isset($value[0]) ? $value[0] : null;
        }

        $this->value = $value;
    }
}
