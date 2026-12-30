<?php

namespace App\Core\Filament\Resources\Users\Pages;

use App\Core\Constants\Admin\Logs\ActivityLogConstants;
use App\Core\Filament\Resources\Users\UserResource;
use App\Core\Filament\Widgets\ActivityLogGlance;
use App\Core\Models\User;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListUsers extends ListRecords
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label(__('admin/user.create.title')),
        ];
    }

    protected function getFooterWidgets(): array
    {
        return [
            ActivityLogGlance::make([
                'logName' => ActivityLogConstants::DEFAULT_LOG_NAME,
                'modelClass' => User::class,
            ]),
        ];
    }
}
