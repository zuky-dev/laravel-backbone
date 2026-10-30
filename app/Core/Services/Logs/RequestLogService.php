<?php

namespace App\Core\Services\Logs;

use App\Core\Services\BaseService;
use App\Core\Models\Logs\RequestLog;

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
