<?php

namespace App\Core\Filament\Resources\ScheduleLogs\Tables;

use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ScheduleLogsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('command')
                    ->label(__('admin/logs.schedule-logs.index.columns.command'))
                    ->searchable(),
                TextColumn::make('expression')
                    ->label(__('admin/logs.schedule-logs.index.columns.expression'))
                    ->limit(50),
                TextColumn::make('projectGitString')
                    ->label(__('admin/logs.schedule-logs.index.columns.commit'))
                    ->searchable(),
                TextColumn::make('created_at')
                    ->since()
                    ->dateTimeTooltip()
                    ->sortable()
                    ->label(__('admin/logs.schedule-logs.index.columns.created-at'))
            ])
            ->filters([
                Filter::make('created_at')
                    ->form([
                        DatePicker::make('created_from')
                            ->label(__('admin/logs.schedule-logs.index.filter.created-from')),
                        DatePicker::make('created_until')
                            ->label(__('admin/logs.schedule-logs.index.filter.created-until')),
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
            ])
            ->defaultSort('created_at', direction: 'desc');
    }
}
