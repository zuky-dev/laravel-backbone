<?php

namespace App\Core\Http\Types\Datatable\Column;

use App\Auth\Models\AbstractAuthenticatable;
use App\Core\Models\AbstractModel;
use App\Core\Models\Logs\Activity;

abstract class Column
{
    public const POSITION_START = 'start';
    public const POSITION_END = 'end';
    public const POSITION_CENTER = 'center';

    public const POSITION_VALUES = [
        self::POSITION_START,
        self::POSITION_CENTER,
        self::POSITION_END
    ];

    protected string $title;
    protected string $position = self::POSITION_START;
    protected ?string $sortName = null;

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getPosition(): string
    {
        return $this->position;
    }

    public function position(?string $position): self
    {
        $position = in_array($position, self::POSITION_VALUES) ? $position : self::POSITION_START;

        $this->position = $position;
        return $this;
    }

    public function sortable(?string $sortName = null): self
    {
        $this->sortName = $sortName;
        return $this;
    }

    public function isSortable(): bool
    {
        return isset($this->sortName);
    }

    public function getSortableName(): ?string
    {
        return $this->sortName;
    }

    abstract public function render(AbstractModel|AbstractAuthenticatable|Activity $model): string;
}
