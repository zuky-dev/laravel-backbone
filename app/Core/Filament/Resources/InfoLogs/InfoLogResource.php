<?php

namespace App\Core\Filament\Resources\InfoLogs;

use App\Auth\Constants\AuthConstants;
use App\Core\Enums\Admin\NavigationGroupsEnum;
use App\Core\Filament\Resources\InfoLogs\Pages\ListInfoLogs;
use App\Core\Filament\Resources\InfoLogs\Pages\ViewInfoLog;
use App\Core\Filament\Resources\InfoLogs\Schemas\InfoLogInfolist;
use App\Core\Filament\Resources\InfoLogs\Tables\InfoLogsTable;
use App\Core\Models\Logs\InfoLog;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class InfoLogResource extends Resource
{
    protected static ?string $model = InfoLog::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::ArchiveBox;

    protected static string | UnitEnum | null $navigationGroup = NavigationGroupsEnum::LOG_WATCH;

    protected static bool $hasTitleCaseModelLabel = false;

    protected static ?string $recordTitleAttribute = 'uuid';

    public static function canAccess(): bool
    {
        return auth()->user()?->can(AuthConstants::CAN_LOGWATCH) ?? false;
    }

    public static function infolist(Schema $schema): Schema
    {
        return InfoLogInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return InfoLogsTable::configure($table);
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
            'index' => ListInfoLogs::route('/'),
            'view' => ViewInfoLog::route('/{record}'),
        ];
    }

    public static function getNavigationLabel(): string
    {
        return __('navigation.admin.dropdown.info-logs');
    }

    public static function getModelLabel(): string
    {
        return __('admin/logs.info-logs.show.title');
    }

    public static function getPluralModelLabel(): string
    {
        return __('navigation.admin.dropdown.info-logs');
    }
}
