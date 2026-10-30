<?php

namespace App\Core\Services\Logs;

use App\Core\Services\BaseService;
use App\Core\Models\Logs\InfoLog;

class InfoLogService extends BaseService
{
    public function __construct(
        InfoLog $model
    ) {
        parent::__construct($model);
    }

    public function findByUuid(string $name): ?InfoLog
    {
        return $this->model
            ->where('uuid', $name)
            ->first();
    }
}
