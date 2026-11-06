<?php

namespace App\Core\Http\Types\Datatable\Column\Logs\ActivityLog;

use App\Core\Models\AbstractModel;
use App\Auth\Models\AbstractAuthenticatable;
use App\Core\Http\Types\Datatable\Column\Column;
use App\Core\Models\Logs\Activity;

class DescriptionColumn extends Column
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

        $name = $model->causer?->displayName ?? __('admin/user.unknown');

        return __('admin/activity-log.values.description.' . $model->event, [
            'name' => $name,
            'id' => $model->subject_id
        ]);
    }
}
