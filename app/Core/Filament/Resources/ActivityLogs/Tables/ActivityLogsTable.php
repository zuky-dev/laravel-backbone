<?php

namespace App\Core\Filament\Resources\ActivityLogs\Tables;

use App\Core\Filament\Tables\Columns\ActivityLog\AttributeChangesColumn;
use App\Core\Filament\Tables\Columns\ActivityLog\PropertiesColumn;
use App\Core\Models\Logs\Activity;
use App\Core\Models\User;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ActivityLogsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label(__('datatable/columns.id')),
                TextColumn::make('log_name')
                    ->label(__('admin/logs.activity-logs.index.columns.log-name'))
                    ->formatStateUsing(
                        fn(string $state): string => __('admin/activity-log.values.log_name.' . $state)
                    )
                    ->badge(),
                TextColumn::make('event')
                    ->label(__('admin/logs.activity-logs.index.columns.event'))
                    ->formatStateUsing(
                        fn(string $state): string => __('admin/activity-log.values.event.' . $state)
                    )
                    ->badge(),
                TextColumn::make('causer_id')
                    ->label(__('admin/logs.activity-logs.index.columns.causer'))
                    ->formatStateUsing(
                        fn(Activity $record): string => $record->causer->name
                    ),
                TextColumn::make('subject_id')
                    ->label(__('admin/logs.activity-logs.index.columns.subject'))
                    ->formatStateUsing(
                        fn(string $state, Activity $record): string => $record->subject_type . ':' . $state
                    ),
                AttributeChangesColumn::make('attribute_changes'),
                PropertiesColumn::make('properties'),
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
                            ->label(__('admin/logs.activity-logs.index.filter.created-from')),
                        DatePicker::make('created_until')
                            ->label(__('admin/logs.activity-logs.index.filter.created-until')),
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
                SelectFilter::make('log-name')
                    ->label(__('admin/logs.activity-logs.index.filter.log-name'))
                    ->options(__('admin/activity-log.values.log_name'))
                    ->multiple(),
                SelectFilter::make('event')
                    ->label(__('admin/logs.activity-logs.index.filter.event'))
                    ->options(__('admin/activity-log.values.event'))
                    ->multiple(),
                SelectFilter::make('causer_id')
                    ->label(__('admin/logs.activity-logs.index.filter.causer-id'))
                    ->options(
                        User::withTrashed()
                            ->orderBy('last_name', 'ASC')
                            ->orderBy('first_name', 'ASC')
                            ->get()
                            ->mapWithKeys(function (User $user, int $key) {
                                return [$user->id => ($user->trashed() ? '-' : '') . $user->name];
                            })->toArray()
                    )
                    ->multiple(),
                SelectFilter::make('subject_type')
                    ->label(__('admin/logs.activity-logs.index.filter.subject-type'))
                    ->options(
                        Activity::distinct('subject_type')
                            ->orderBy('subject_type', 'ASC')
                            ->get()
                            ->mapWithKeys(function (Activity $activity, int $key) {
                                return [$activity->subject_type => $activity->subject_type];
                            })->toArray()
                    )
                    ->multiple(),
                Filter::make('subject_id')
                    ->form([
                        TextInput::make('subject_id')
                            ->label(__('admin/logs.activity-logs.index.filter.subject-id')),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['subject_id'],
                                fn(Builder $query, $id): Builder => $query->where('subject_id', 'like', '%' . $id . '%'),
                            );
                    }),
            ])
            ->filtersFormColumns(2)
            ->defaultSort('created_at', direction: 'desc');
    }
}
