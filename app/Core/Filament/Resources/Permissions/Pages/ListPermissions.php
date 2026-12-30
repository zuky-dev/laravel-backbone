<?php

namespace App\Core\Filament\Resources\Permissions\Pages;

use App\Core\Constants\Admin\Logs\ActivityLogConstants;
use App\Core\Filament\Resources\Permissions\PermissionResource;
use App\Core\Filament\Widgets\ActivityLogGlance;
use App\Core\Models\Permission;
use Filament\Resources\Pages\ListRecords;

class ListPermissions extends ListRecords
{
    protected static string $resource = PermissionResource::class;

    protected function getFooterWidgets(): array
    {
        return [
            ActivityLogGlance::make([
                'logName' => ActivityLogConstants::DEFAULT_LOG_NAME,
                'modelClass' => Permission::class,
            ]),
        ];
    }
}
