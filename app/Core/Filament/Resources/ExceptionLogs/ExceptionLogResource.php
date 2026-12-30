<?php

namespace App\Core\Filament\Resources\ExceptionLogs;

use App\Auth\Constants\AuthConstants;
use App\Core\Enums\Admin\NavigationGroupsEnum;
use App\Core\Filament\Resources\ExceptionLogs\Pages\CreateExceptionLog;
use App\Core\Filament\Resources\ExceptionLogs\Pages\EditExceptionLog;
use App\Core\Filament\Resources\ExceptionLogs\Pages\ListExceptionLogs;
use App\Core\Filament\Resources\ExceptionLogs\Pages\ViewExceptionLog;
use App\Core\Filament\Resources\ExceptionLogs\Schemas\ExceptionLogForm;
use App\Core\Filament\Resources\ExceptionLogs\Schemas\ExceptionLogInfolist;
use App\Core\Filament\Resources\ExceptionLogs\Tables\ExceptionLogsTable;
use App\Core\Models\Logs\ExceptionLog;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class ExceptionLogResource extends Resource
{
    protected static ?string $model = ExceptionLog::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::BugAnt;

    protected static string | UnitEnum | null $navigationGroup = NavigationGroupsEnum::LOG_WATCH;

    protected static bool $hasTitleCaseModelLabel = false;

    protected static ?string $recordTitleAttribute = 'uuid';

    public static function canAccess(): bool
    {
        return auth()->user()?->can(AuthConstants::CAN_LOGWATCH) ?? false;
    }

    public static function infolist(Schema $schema): Schema
    {
        return ExceptionLogInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ExceptionLogsTable::configure($table);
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
            'index' => ListExceptionLogs::route('/'),
            'view' => ViewExceptionLog::route('/{record}'),
        ];
    }

    public static function getNavigationLabel(): string
    {
        return __('navigation.admin.dropdown.exceptions');
    }

    public static function getModelLabel(): string
    {
        return __('admin/logs.exceptions.show.title');
    }

    public static function getPluralModelLabel(): string
    {
        return __('navigation.admin.dropdown.exceptions');
    }
}
