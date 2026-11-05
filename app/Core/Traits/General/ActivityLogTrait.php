<?php

namespace App\Core\Traits\General;

use App\Core\Services\Logs\ActivityLogService;

trait ActivityLogTrait
{
    protected function logActivity(
        string $logName,
        string $event,
        $model = null,
        ?string $description = null,
        ?array $properties = []
    ): void {
        ActivityLogService::log(
            $logName,
            $event,
            $model,
            $description,
            $properties
        );
    }
}
