<?php

namespace App\Core\Http\Types\Datatable\Column\Developer\DynamicConfig;

use App\Core\Models\AbstractModel;
use App\Auth\Models\AbstractAuthenticatable;
use App\Core\Models\Developer\DynamicConfig;
use App\Core\Http\Types\Datatable\Column\Column;

class ValueColumn extends Column
{
    public function __construct(
        protected string $title,
        protected string $field,
    ) {}

    public static function make(string $title, string $field): self
    {
        return new self($title, $field);
    }

    public function render(AbstractModel|AbstractAuthenticatable $model): string
    {
        /**
         * @var DynamicConfig $model
         */

        return view('datatable.column.developer.dynamic-config.value-column', [
            'type' => $model->type,
            'value' => $model->{$this->field}
        ])->render();
    }
}
