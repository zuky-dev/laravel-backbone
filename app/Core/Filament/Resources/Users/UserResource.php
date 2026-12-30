<?php

namespace App\Core\Filament\Resources\Users;

use App\Auth\Constants\AuthConstants;
use App\Core\Enums\Admin\NavigationGroupsEnum;
use App\Core\Filament\Resources\Users\Pages\CreateUser;
use App\Core\Filament\Resources\Users\Pages\EditUser;
use App\Core\Filament\Resources\Users\Pages\ListUsers;
use App\Core\Filament\Resources\Users\Schemas\UserForm;
use App\Core\Filament\Resources\Users\Tables\UsersTable;
use App\Core\Models\User;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Users;

    protected static ?string $recordTitleAttribute = 'email';

    protected static string | UnitEnum | null $navigationGroup = NavigationGroupsEnum::ADMIN;

    protected static bool $hasTitleCaseModelLabel = false;

    public static function canAccess(): bool
    {
        return auth()->user()?->can(AuthConstants::CAN_ADMIN) ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return UserForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UsersTable::configure($table);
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
            'index' => ListUsers::route('/'),
            'create' => CreateUser::route('/create'),
            'edit' => EditUser::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }

    public static function getNavigationLabel(): string
    {
        return __('navigation.admin.dropdown.users');
    }

    public static function getModelLabel(): string
    {
        return __('admin/user.show.title');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin/user.index.title');
    }
}
