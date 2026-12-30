<?php

namespace App\Core\Filament\Resources\Roles\Tables;

use App\Core\Models\Role;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class RolesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn(Builder $query) => $query->with('permissions')->withCount('users'))
            ->columns([
                TextColumn::make('label')
                    ->label(__('fields.title')),
                TextColumn::make('description')
                    ->label(__('fields.description'))
                    ->state(fn(Role $record): ?string => $record->description ?: null)
                    ->placeholder('—')
                    ->wrap(),
                TextColumn::make('users_count')
                    ->label(__('resources.users.plural')),
                IconColumn::make('basic')
                    ->label(__('roles.basic'))
                    ->state(fn(Role $record): ?bool => $record->isBasic() ?: null)
                    ->icon(Heroicon::LockClosed)
                    ->color('gray'),
            ])
            ->recordActions([
                EditAction::make(),
                self::configureDelete(DeleteAction::make()),
            ])
            ->paginated(false)
            ->defaultSort('id');
    }

    public static function configureDelete(DeleteAction $action): DeleteAction
    {
        return $action->modalDescription(function (Role $record): ?string {
            $count = $record->users()->count();

            return $count > 0 ? trans_choice('roles.delete_warning', $count) : null;
        });
    }
}
