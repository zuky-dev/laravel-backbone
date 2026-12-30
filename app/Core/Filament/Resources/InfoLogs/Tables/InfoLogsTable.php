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
                    ->label(__('fields.uuid'))
                    ->searchable(),
                TextColumn::make('level')
                    ->label(__('fields.severity'))
                    ->badge()
                    ->color(
                        fn(InfoLog $record): string => $record->colorClass
                    )
                    ->formatStateUsing(
                        fn(string $state): string => __('logs.severities.' . $state)
                    )
                    ->sortable(
                        query: fn(Builder $query, string $direction): Builder => $query->orderSeverity($direction)
                    ),

                TextColumn::make('message')
                    ->label(__('fields.message'))
                    ->limit(50),
                TextColumn::make('created_at')
                    ->since()
                    ->dateTimeTooltip()
                    ->sortable()
                    ->label(__('fields.created_at'))
            ])
            ->filters([
                Filter::make('created_at')
                    ->form([
                        DatePicker::make('created_from')
                            ->label(__('fields.created_from')),
                        DatePicker::make('created_until')
                            ->label(__('fields.created_until')),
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
                    ->label(__('fields.severity'))
                    ->options(__('logs.severities'))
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
