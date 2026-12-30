<?php

namespace App\Core\Filament\Resources\Users\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('account')
                    ->label(__('auth.form.account'))
                    ->searchable(),
                TextColumn::make('email')
                    ->label(__('auth.form.email'))
                    ->searchable(),
                TextColumn::make('first_name')
                    ->label(__('admin/user.profile.firstName'))
                    ->searchable(),
                TextColumn::make('last_name')
                    ->label(__('admin/user.profile.lastName'))
                    ->searchable(),
                TextColumn::make('title_before')
                    ->label(__('admin/user.profile.titleBefore'))
                    ->searchable(),
                TextColumn::make('title_after')
                    ->label(__('admin/user.profile.titleAfter'))
                    ->searchable(),
                TextColumn::make('email_verified_at')
                    ->label(__('admin/user.index.columns.email-verified-at'))
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label(__('admin/user.index.columns.created-at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label(__('admin/user.index.columns.updated-at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('deleted_at')
                    ->label(__('admin/user.index.columns.deleted-at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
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
