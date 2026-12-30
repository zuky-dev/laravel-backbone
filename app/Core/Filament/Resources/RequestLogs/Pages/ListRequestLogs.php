<?php

namespace App\Core\Filament\Resources\RequestLogs\Pages;

use App\Core\Constants\Admin\Logs\ActivityLogConstants;
use App\Core\Filament\Resources\RequestLogs\RequestLogResource;
use App\Core\Filament\Widgets\ActivityLogGlance;
use App\Core\Models\Logs\RequestLog;
use Filament\Resources\Pages\ListRecords;

class ListRequestLogs extends ListRecords
{
    protected static string $resource = RequestLogResource::class;

    protected function getFooterWidgets(): array
    {
        return [
            ActivityLogGlance::make([
                'logName' => ActivityLogConstants::LOG_AUDIT_LOG_NAME,
                'modelClass' => RequestLog::class,
            ]),
        ];
    }
}
