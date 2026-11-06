<?php

namespace App\Core\Http\Types\Datatable\Column\Logs\ActivityLog;

use App\Core\Models\AbstractModel;
use App\Auth\Models\AbstractAuthenticatable;
use App\Core\Http\Types\Datatable\Column\Column;
use App\Core\Models\Logs\Activity;

class SubjectColumn extends Column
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

        return !is_null($model->subject_type) && !is_null($model->subject_id) ?
            __('admin/activity-log.models.' . $model->subject_type . '.title') . ': ' . $model->subject_id :
            '';
    }
}
