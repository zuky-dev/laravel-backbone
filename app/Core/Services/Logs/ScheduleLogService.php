<?php

namespace App\Core\Services\Logs;

use App\Core\Services\BaseService;
use App\Core\Models\Logs\ScheduleLog;

class ScheduleLogService extends BaseService
{
    public function __construct(
        ScheduleLog $model
    ) {
        parent::__construct($model);
    }
}
