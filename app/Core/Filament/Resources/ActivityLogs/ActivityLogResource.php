<?php

namespace App\Core\Filament\Resources\ActivityLogs;

use App\Auth\Constants\AuthConstants;
use App\Core\Enums\Admin\NavigationGroupsEnum;
use App\Core\Filament\Resources\ActivityLogs\Pages\ListActivityLogs;
use App\Core\Filament\Resources\ActivityLogs\Tables\ActivityLogsTable;
use App\Core\Models\Logs\Activity;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class ActivityLogResource extends Resource
{
    protected static ?string $model = Activity::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::DocumentPlus;

    protected static string | UnitEnum | null $navigationGroup = NavigationGroupsEnum::LOG_WATCH;

    protected static bool $hasTitleCaseModelLabel = false;

    protected static ?string $recordTitleAttribute = 'id';

    public static function canAccess(): bool
    {
        return auth()->user()?->can(AuthConstants::CAN_LOGWATCH) ?? false;
    }

    public static function table(Table $table): Table
    {
        return ActivityLogsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListActivityLogs::route('/'),
        ];
    }

    public static function getNavigationLabel(): string
    {
        return __('navigation.admin.dropdown.activity-logs');
    }

    public static function getModelLabel(): string
    {
        return __('admin/logs.activity-logs.show.title');
    }

    public static function getPluralModelLabel(): string
    {
        return __('navigation.admin.dropdown.activity-logs');
    }
}
