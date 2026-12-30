<?php

namespace App\Core\Filament\Resources\RequestLogs;

use App\Auth\Constants\AuthConstants;
use App\Core\Enums\Admin\NavigationGroupsEnum;
use App\Core\Filament\Resources\RequestLogs\Pages\CreateRequestLog;
use App\Core\Filament\Resources\RequestLogs\Pages\EditRequestLog;
use App\Core\Filament\Resources\RequestLogs\Pages\ListRequestLogs;
use App\Core\Filament\Resources\RequestLogs\Pages\ViewRequestLog;
use App\Core\Filament\Resources\RequestLogs\Schemas\RequestLogForm;
use App\Core\Filament\Resources\RequestLogs\Schemas\RequestLogInfolist;
use App\Core\Filament\Resources\RequestLogs\Tables\RequestLogsTable;
use App\Core\Models\Logs\RequestLog;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class RequestLogResource extends Resource
{
    protected static ?string $model = RequestLog::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::GlobeEuropeAfrica;

    protected static string | UnitEnum | null $navigationGroup = NavigationGroupsEnum::LOG_WATCH;

    protected static bool $hasTitleCaseModelLabel = false;

    protected static ?string $recordTitleAttribute = 'uuid';

    public static function canAccess(): bool
    {
        return auth()->user()?->can(AuthConstants::CAN_LOGWATCH) ?? false;
    }

    public static function infolist(Schema $schema): Schema
    {
        return RequestLogInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RequestLogsTable::configure($table);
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
            'index' => ListRequestLogs::route('/'),
            'view' => ViewRequestLog::route('/{record}'),
        ];
    }

    public static function getNavigationLabel(): string
    {
        return __('navigation.admin.dropdown.request-logs');
    }

    public static function getModelLabel(): string
    {
        return __('admin/logs.access-logs.show.title');
    }

    public static function getPluralModelLabel(): string
    {
        return __('navigation.admin.dropdown.request-logs');
    }
}
