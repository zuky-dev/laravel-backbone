<?php

namespace App\Core\Filament\Resources\ExceptionLogs\Tables;

use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ExceptionLogsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('reference')
                    ->label(__('admin/logs.exceptions.index.columns.uuid'))
                    ->searchable(),
                TextColumn::make('message')
                    ->label(__('admin/logs.exceptions.index.columns.message'))
                    ->limit(50),
                TextColumn::make('created_at')
                    ->since()
                    ->dateTimeTooltip()
                    ->sortable()
                    ->label(__('admin/logs.exceptions.index.columns.thrown-at'))
            ])
            ->filters([
                Filter::make('created_at')
                    ->form([
                        DatePicker::make('created_from')
                            ->label(__('admin/logs.exceptions.index.filter.created-from')),
                        DatePicker::make('created_until')
                            ->label(__('admin/logs.exceptions.index.filter.created-until')),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['created_from'],
                                fn(Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date),
                            )
                            ->when(
                                $data['created_until'],
                                fn(Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date),
                            );
                    })
            ])
            ->recordActions([
                ViewAction::make(),
            ])
            ->defaultSort('created_at', direction: 'desc');
    }
}
