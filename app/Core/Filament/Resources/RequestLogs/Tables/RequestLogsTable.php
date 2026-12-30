<?php

namespace App\Core\Filament\Resources\RequestLogs\Tables;

use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class RequestLogsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('reference')
                    ->label(__('admin/logs.access-logs.index.columns.uuid'))
                    ->searchable(),
                TextColumn::make('reference')
                    ->label(__('admin/logs.access-logs.index.columns.ip-address'))
                    ->searchable(),
                TextColumn::make('method')
                    ->label(__('admin/logs.access-logs.index.columns.method')),
                TextColumn::make('responseStatus')
                    ->label(__('admin/logs.access-logs.index.columns.response-status')),
                TextColumn::make('uri')
                    ->label(__('admin/logs.access-logs.index.columns.uri'))
                    ->limit(50)
                    ->searchable(),
                TextColumn::make('authString')
                    ->label(__('admin/logs.access-logs.index.columns.user')),
                TextColumn::make('created_at')
                    ->since()
                    ->dateTimeTooltip()
                    ->sortable()
                    ->label(__('admin/logs.access-logs.index.columns.created-at'))
            ])
            ->filters([
                Filter::make('created_at')
                    ->form([
                        DatePicker::make('created_from')
                            ->label(__('admin/logs.access-logs.index.filter.created-from')),
                        DatePicker::make('created_until')
                            ->label(__('admin/logs.access-logs.index.filter.created-until')),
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
            ->recordActions([
                ViewAction::make(),
            ])
            ->defaultSort('created_at', direction: 'desc');
    }
}
