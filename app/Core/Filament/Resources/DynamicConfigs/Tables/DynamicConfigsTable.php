<?php

namespace App\Core\Filament\Resources\DynamicConfigs\Tables;

use App\Core\Filament\Tables\Columns\DynamicConfig\ValueColumn;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DynamicConfigsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label(__('fields.identifier'))
                    ->searchable(),
                TextColumn::make('label')
                    ->label(__('fields.name'))
                    ->searchable(),
                ValueColumn::make('value')
                    ->label(__('fields.value'))
                    ->searchable(['value', 'default_value']),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->defaultSort('name', direction: 'asc');
    }
}
