<?php

namespace App\Core\Services\Logs;

use App\Core\Services\BaseService;
use App\Core\Models\Logs\ExceptionLog;

class ExceptionService extends BaseService
{
    public function __construct(
        ExceptionLog $model
    ) {
        parent::__construct($model);
    }

    public function findByUuid(string $name): ?ExceptionLog
    {
        return $this->model
            ->where('uuid', $name)
            ->first();
    }
}
