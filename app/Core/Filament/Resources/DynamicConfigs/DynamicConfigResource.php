<?php

namespace App\Core\Filament\Resources\DynamicConfigs;

use App\Auth\Constants\AuthConstants;
use App\Core\Enums\Admin\NavigationGroupsEnum;
use App\Core\Filament\Resources\DynamicConfigs\Pages\CreateDynamicConfig;
use App\Core\Filament\Resources\DynamicConfigs\Pages\EditDynamicConfig;
use App\Core\Filament\Resources\DynamicConfigs\Pages\ListDynamicConfigs;
use App\Core\Filament\Resources\DynamicConfigs\Schemas\DynamicConfigForm;
use App\Core\Filament\Resources\DynamicConfigs\Tables\DynamicConfigsTable;
use App\Core\Models\DynamicConfig;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class DynamicConfigResource extends Resource
{
    protected static ?string $model = DynamicConfig::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Cog;

    protected static string | UnitEnum | null $navigationGroup = NavigationGroupsEnum::DEVELOPER;

    protected static bool $hasTitleCaseModelLabel = false;

    protected static ?string $recordTitleAttribute = 'name';

    public static function canAccess(): bool
    {
        return auth()->user()?->can(AuthConstants::CAN_SUPERADMIN) ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return DynamicConfigForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DynamicConfigsTable::configure($table);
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
            'index' => ListDynamicConfigs::route('/'),
            'edit' => EditDynamicConfig::route('/{record}/edit'),
        ];
    }

    public static function getNavigationLabel(): string
    {
        return __('navigation.admin.dropdown.dynamic-config');
    }

    public static function getModelLabel(): string
    {
        return __('admin/developer.dynamic-config.show.title');
    }

    public static function getPluralModelLabel(): string
    {
        return __('navigation.admin.dropdown.dynamic-config');
    }
}
