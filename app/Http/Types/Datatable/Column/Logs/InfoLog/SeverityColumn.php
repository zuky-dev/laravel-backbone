<?php

namespace App\Http\Types\Datatable\Column\Logs\InfoLog;

use App\Models\AbstractModel;
use App\Models\AbstractAuthenticatable;
use App\Models\Developer\DynamicConfig;
use App\Http\Types\Datatable\Column\Column;

class SeverityColumn extends Column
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

        return view('datatable.column.logs.info-log.severity-column', [
            'severity' => $model->severity,
            'color' => $model->colorClass
        ])->render();
    }
}
