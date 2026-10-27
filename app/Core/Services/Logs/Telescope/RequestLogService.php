<?php

namespace App\Core\Services\Logs\Telescope;

use App\Core\Services\BaseService;
use App\Core\Models\Logs\Telescope\InfoLog;
use App\Core\Models\Logs\Telescope\RequestLog;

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
