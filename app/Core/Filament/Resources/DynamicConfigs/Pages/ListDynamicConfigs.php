<?php

namespace App\Core\Filament\Resources\DynamicConfigs\Pages;

use App\Core\Constants\Admin\Logs\ActivityLogConstants;
use App\Core\Filament\Resources\DynamicConfigs\DynamicConfigResource;
use App\Core\Filament\Widgets\ActivityLogGlance;
use App\Core\Models\DynamicConfig;
use Filament\Resources\Pages\ListRecords;

class ListDynamicConfigs extends ListRecords
{
    protected static string $resource = DynamicConfigResource::class;

    protected function getFooterWidgets(): array
    {
        return [
            ActivityLogGlance::make([
                'logName' => ActivityLogConstants::DEFAULT_LOG_NAME,
                'modelClass' => DynamicConfig::class,
            ]),
        ];
    }
}
