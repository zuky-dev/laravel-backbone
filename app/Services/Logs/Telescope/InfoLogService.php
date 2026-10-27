<?php

namespace App\Services\Logs\Telescope;

use App\Services\BaseService;
use App\Models\Logs\Telescope\InfoLog;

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
