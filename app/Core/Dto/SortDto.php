<?php

namespace App\Core\Dto;

use App\Core\Constants\Model\SortConstants;
use App\Core\Dto\AbstractDto;

class SortDto extends AbstractDto
{
    public function __construct(
        private string $column,
        private string $direction
    ) {
        $this->direction = in_array($direction, SortConstants::TYPES) ?
            $direction :
            SortConstants::TYPE_ASC;
    }

    public static function make(string $column, string $direction = SortConstants::TYPE_ASC): self
    {
        return new self($column, $direction);
    }

    public function column(): string
    {
        return $this->column;
    }

    public function direction(): string
    {
        return $this->direction;
    }

    public function toArray(): array
    {
        return [
            'column' => $this->column,
            'direction' => $this->direction
        ];
    }
}
