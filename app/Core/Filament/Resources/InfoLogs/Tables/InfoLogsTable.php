<?php

namespace App\Core\Filament\Resources\InfoLogs\Tables;

use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use App\Core\Models\Logs\InfoLog;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;

class InfoLogsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('reference')
                    ->label(__('admin/logs.info-logs.index.columns.uuid'))
                    ->searchable(),
                TextColumn::make('level')
                    ->label(__('admin/logs.info-logs.index.columns.severity'))
                    ->badge()
                    ->color(
                        fn(InfoLog $record): string => $record->colorClass
                    )
                    ->formatStateUsing(
                        fn(string $state): string => __('admin/logs.info-logs.index.filter.severity.values.' . $state)
                    )
                    ->sortable(
                        query: fn(Builder $query, string $direction): Builder => $query->orderSeverity($direction)
                    ),

                TextColumn::make('message')
                    ->label(__('admin/logs.info-logs.index.columns.message'))
                    ->limit(50),
                TextColumn::make('created_at')
                    ->since()
                    ->dateTimeTooltip()
                    ->sortable()
                    ->label(__('admin/logs.info-logs.index.columns.created-at'))
            ])
            ->filters([
                Filter::make('created_at')
                    ->form([
                        DatePicker::make('created_from')
                            ->label(__('admin/logs.info-logs.index.filter.created-from')),
                        DatePicker::make('created_until')
                            ->label(__('admin/logs.info-logs.index.filter.created-until')),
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
                    }),
                SelectFilter::make('level')
                    ->label(__('admin/logs.info-logs.index.filter.severity.title'))
                    ->options(__('admin/logs.info-logs.index.filter.severity.values'))
                    ->multiple()
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['values'],
                                fn(Builder $query, $level): Builder => $query->filterSeverity($level),
                            );
                    }),
            ])
            ->recordActions([
                ViewAction::make(),
            ])
            ->defaultSort('created_at', direction: 'desc');
    }
}
