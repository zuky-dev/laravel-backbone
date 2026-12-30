<?php

namespace App\Core\Filament\Resources\Roles;

use App\Core\Enums\Admin\NavigationGroupsEnum;
use App\Core\Filament\Resources\Roles\Pages\CreateRole;
use App\Core\Filament\Resources\Roles\Pages\EditRole;
use App\Core\Filament\Resources\Roles\Pages\ListRoles;
use App\Core\Filament\Resources\Roles\Schemas\RoleForm;
use App\Core\Filament\Resources\Roles\Tables\RolesTable;
use App\Core\Models\Role;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

/**
 * Who may do what is decided by `RolePolicy`
 */
class RoleResource extends Resource
{
    protected static ?string $model = Role::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::ShieldCheck;

    protected static string | UnitEnum | null $navigationGroup = NavigationGroupsEnum::ADMIN;

    protected static bool $hasTitleCaseModelLabel = false;

    protected static ?string $recordTitleAttribute = 'label';

    // `label` is not a column
    protected static bool $isGloballySearchable = false;

    public static function form(Schema $schema): Schema
    {
        return RoleForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RolesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListRoles::route('/'),
            'create' => CreateRole::route('/create'),
            'edit' => EditRole::route('/{record}/edit'),
        ];
    }

    public static function getNavigationLabel(): string
    {
        return __('resources.roles.plural');
    }

    public static function getModelLabel(): string
    {
        return __('resources.roles.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('resources.roles.plural');
    }
}
