<?php

namespace App\Core\Filament\Resources\Permissions\Tables;

use App\Core\Models\Permission;
use App\Core\Services\RoleService;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PermissionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('label')
                    ->label(__('fields.title')),
                TextColumn::make('name')
                    ->label(__('roles.code'))
                    ->badge()
                    ->color('gray'),
                TextColumn::make('description')
                    ->label(__('fields.description'))
                    ->state(fn(Permission $record): ?string => $record->description ?: null)
                    ->placeholder('—')
                    ->wrap(),
            ])
            ->recordActions([
                EditAction::make()
                    ->modalHeading(__('permissions.edit'))
                    ->mutateRecordDataUsing(fn(Permission $record): array => $record->getTranslations())
                    ->using(fn(Permission $record, array $data) => app(RoleService::class)->savePermission($record, $data)),
            ])
            ->paginated(false)
            ->defaultSort('id');
    }
}
