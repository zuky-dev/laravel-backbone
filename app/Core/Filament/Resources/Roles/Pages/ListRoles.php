<?php

namespace App\Core\Filament\Resources\Roles\Pages;

use App\Core\Constants\Admin\Logs\ActivityLogConstants;
use App\Core\Filament\Resources\Roles\RoleResource;
use App\Core\Filament\Widgets\ActivityLogGlance;
use App\Core\Models\Role;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRoles extends ListRecords
{
    protected static string $resource = RoleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label(__('roles.create')),
        ];
    }

    protected function getFooterWidgets(): array
    {
        return [
            ActivityLogGlance::make([
                'logName' => ActivityLogConstants::DEFAULT_LOG_NAME,
                'modelClass' => Role::class,
            ]),
        ];
    }
}
