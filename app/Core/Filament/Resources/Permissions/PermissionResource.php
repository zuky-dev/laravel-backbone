<?php

namespace App\Core\Filament\Resources\Permissions;

use App\Auth\Constants\AuthConstants;
use App\Core\Enums\Admin\NavigationGroupsEnum;
use App\Core\Filament\Resources\Permissions\Pages\ListPermissions;
use App\Core\Filament\Resources\Permissions\Schemas\PermissionForm;
use App\Core\Filament\Resources\Permissions\Tables\PermissionsTable;
use App\Core\Models\Permission;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class PermissionResource extends Resource
{
    protected static ?string $model = Permission::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Key;

    protected static string | UnitEnum | null $navigationGroup = NavigationGroupsEnum::DEVELOPER;

    protected static bool $hasTitleCaseModelLabel = false;

    protected static ?string $recordTitleAttribute = 'label';

    // `label` is not a column
    protected static bool $isGloballySearchable = false;

    public static function canAccess(): bool
    {
        return auth()->user()?->can(AuthConstants::CAN_SUPERADMIN) ?? false;
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return PermissionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PermissionsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPermissions::route('/'),
        ];
    }

    public static function getNavigationLabel(): string
    {
        return __('resources.permissions.plural');
    }

    public static function getModelLabel(): string
    {
        return __('resources.permissions.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('resources.permissions.plural');
    }
}
