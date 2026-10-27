<?php

namespace App\Core\Dto;

use Carbon\Carbon;
use App\Core\Constants\Model\FilterConstants;

class FilterDto extends AbstractDto
{
    public function __construct(
        private string $column,
        private string|array|int|null|Carbon $value,
        private string $clause = FilterConstants::TYPE_EQUALS,
    ) {
        $this->clause = in_array($clause, FilterConstants::TYPES) ?
            $clause :
            FilterConstants::TYPE_EQUALS;
    }

    public static function make(
        string $column,
        string|array|int|null|Carbon $value,
        string $clause = FilterConstants::TYPE_EQUALS
    ): self {
        return new self($column, $value, $clause);
    }

    public function column(): string
    {
        return $this->column;
    }

    public function value(): string|array|int|null|Carbon
    {
        return $this->value;
    }

    public function clause(): string
    {
        return $this->clause;
    }

    public function toArray(): array
    {
        return [
            'column' => $this->column,
            'value' => $this->value,
            'clause' => $this->clause
        ];
    }
}
