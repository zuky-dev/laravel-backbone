<?php

namespace App\Services\Logs\Telescope;

use App\Services\BaseService;
use App\Models\Logs\Telescope\ExceptionLog;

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
