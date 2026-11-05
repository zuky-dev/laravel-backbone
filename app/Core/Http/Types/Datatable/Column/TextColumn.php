<?php

namespace App\Core\Http\Types\Datatable\Column;

use Str;
use App\Core\Models\AbstractModel;
use App\Auth\Models\AbstractAuthenticatable;
use App\Core\Models\Logs\Activity;

class TextColumn extends Column
{
    public function __construct(
        protected string $title,
        protected string $field,
        protected int $length = 200
    ) {}

    public static function make(string $title, string $field, int $length = 200): self
    {
        return new self($title, $field, $length);
    }

    public function render(AbstractModel|AbstractAuthenticatable|Activity $model): string
    {
        return Str::limit($model->{$this->field} ?? '', $this->length);
    }
}
