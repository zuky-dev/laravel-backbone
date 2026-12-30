<?php

namespace App\Core\Filament\Resources\Users\Tables;

use App\Core\Models\Role;
use App\Core\Models\User;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Facades\Filament;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn(Builder $query) => $query->with(['permissions', 'roles.permissions']))
            ->columns([
                SpatieMediaLibraryImageColumn::make('avatar')
                    ->label('')
                    ->collection(User::MEDIA_AVATAR)
                    ->conversion(User::MEDIA_AVATAR_THUMB)
                    ->visibility('public')
                    ->defaultImageUrl(fn(User $record): string => Filament::getUserAvatarUrl($record))
                    ->circular()
                    ->imageSize(32),
                TextColumn::make('account')
                    ->label(__('fields.account'))
                    ->searchable(),
                TextColumn::make('email')
                    ->label(__('fields.email'))
                    ->searchable(),
                TextColumn::make('first_name')
                    ->label(__('fields.first_name'))
                    ->searchable(),
                TextColumn::make('last_name')
                    ->label(__('fields.last_name'))
                    ->searchable(),
                TextColumn::make('title_before')
                    ->label(__('fields.title_before'))
                    ->searchable(),
                TextColumn::make('title_after')
                    ->label(__('fields.title_after'))
                    ->searchable(),
                TextColumn::make('roles.label')
                    ->label(__('fields.roles'))
                    ->badge(),
                TextColumn::make('email_verified_at')
                    ->label(__('fields.email_verified_at'))
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label(__('fields.created_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label(__('fields.updated_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('deleted_at')
                    ->label(__('fields.deleted_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('roles')
                    ->label(__('fields.roles'))
                    ->relationship('roles', 'name')
                    ->getOptionLabelFromRecordUsing(fn(Role $record): string => $record->label)
                    ->multiple()
                    ->preload(),
                TrashedFilter::make(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->authorizeIndividualRecords('delete'),
                    ForceDeleteBulkAction::make()
                        ->authorizeIndividualRecords('forceDelete'),
                    RestoreBulkAction::make()
                        ->authorizeIndividualRecords('restore'),
                ]),
            ]);
    }
}
