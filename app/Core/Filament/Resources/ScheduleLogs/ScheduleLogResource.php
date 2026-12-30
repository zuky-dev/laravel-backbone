<?php

namespace App\Core\Filament\Resources\ScheduleLogs;

use App\Auth\Constants\AuthConstants;
use App\Core\Enums\Admin\NavigationGroupsEnum;
use App\Core\Filament\Resources\ScheduleLogs\Pages\ListScheduleLogs;
use App\Core\Filament\Resources\ScheduleLogs\Tables\ScheduleLogsTable;
use App\Core\Models\Logs\ScheduleLog;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class ScheduleLogResource extends Resource
{
    protected static ?string $model = ScheduleLog::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Briefcase;

    protected static string | UnitEnum | null $navigationGroup = NavigationGroupsEnum::LOG_WATCH;

    protected static bool $hasTitleCaseModelLabel = false;

    protected static ?string $recordTitleAttribute = 'uuid';

    public static function canAccess(): bool
    {
        return auth()->user()?->can(AuthConstants::CAN_LOGWATCH) ?? false;
    }

    public static function table(Table $table): Table
    {
        return ScheduleLogsTable::configure($table);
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
            'index' => ListScheduleLogs::route('/'),
        ];
    }

    public static function getNavigationLabel(): string
    {
        return __('navigation.admin.dropdown.schedule-logs');
    }

    public static function getModelLabel(): string
    {
        return __('admin/logs.schedule-logs.show.title');
    }

    public static function getPluralModelLabel(): string
    {
        return __('navigation.admin.dropdown.schedule-logs');
    }
}
