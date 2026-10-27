<?php

namespace App\Services\Logs\Telescope;

use App\Services\BaseService;
use App\Models\Logs\Telescope\InfoLog;
use App\Models\Logs\Telescope\RequestLog;

class RequestLogService extends BaseService
{
    public function __construct(
        RequestLog $model
    ) {
        parent::__construct($model);
    }

    public function findByUuid(string $name): ?RequestLog
    {
        return $this->model
            ->where('uuid', $name)
            ->first();
    }
}
