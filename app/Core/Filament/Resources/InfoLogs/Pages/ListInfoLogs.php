<?php

namespace App\Core\Filament\Resources\InfoLogs\Pages;

use App\Core\Constants\Admin\Logs\ActivityLogConstants;
use App\Core\Filament\Resources\InfoLogs\InfoLogResource;
use App\Core\Filament\Widgets\ActivityLogGlance;
use App\Core\Models\Logs\InfoLog;
use Filament\Resources\Pages\ListRecords;

class ListInfoLogs extends ListRecords
{
    protected static string $resource = InfoLogResource::class;

    protected function getFooterWidgets(): array
    {
        return [
            ActivityLogGlance::make([
                'logName' => ActivityLogConstants::LOG_AUDIT_LOG_NAME,
                'modelClass' => InfoLog::class,
            ]),
        ];
    }
}
