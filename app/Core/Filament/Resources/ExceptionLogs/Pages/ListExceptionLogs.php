<?php

namespace App\Core\Filament\Resources\ExceptionLogs\Pages;

use App\Core\Constants\Admin\Logs\ActivityLogConstants;
use App\Core\Filament\Resources\ExceptionLogs\ExceptionLogResource;
use App\Core\Filament\Widgets\ActivityLogGlance;
use App\Core\Models\Logs\ExceptionLog;
use Filament\Resources\Pages\ListRecords;

class ListExceptionLogs extends ListRecords
{
    protected static string $resource = ExceptionLogResource::class;

    protected function getFooterWidgets(): array
    {
        return [
            ActivityLogGlance::make([
                'logName' => ActivityLogConstants::LOG_AUDIT_LOG_NAME,
                'modelClass' => ExceptionLog::class,
            ]),
        ];
    }
}
