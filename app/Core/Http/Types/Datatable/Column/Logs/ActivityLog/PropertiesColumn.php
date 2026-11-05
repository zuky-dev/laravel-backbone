<?php

namespace App\Core\Http\Types\Datatable\Column\Logs\ActivityLog;

use App\Core\Models\AbstractModel;
use App\Auth\Models\AbstractAuthenticatable;
use App\Core\Http\Types\Datatable\Column\Column;
use App\Core\Models\Logs\Activity;

class PropertiesColumn extends Column
{
    public function __construct(
        protected string $title,
        protected string $field,
    ) {}

    public static function make(string $title, string $field): self
    {
        return new self($title, $field);
    }

    public function render(AbstractModel|AbstractAuthenticatable|Activity $model): string
    {
        /**
         * @var Activity $model
         */

        return view('core.admin.activity-log.partials.properties-column', [
            'properties' => $model->properties,
            'git' => $model->projectGitString
        ])->render();
    }
}
