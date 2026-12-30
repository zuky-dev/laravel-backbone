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
                    ->label(__('fields.id')),
                TextColumn::make('log_name')
                    ->label(__('fields.type'))
                    ->formatStateUsing(
                        fn(string $state): string => __('activity.log_names.' . $state)
                    )
                    ->badge(),
                TextColumn::make('event')
                    ->label(__('fields.event'))
                    ->formatStateUsing(
                        fn(string $state): string => __('activity.events.' . $state)
                    )
                    ->badge(),
                TextColumn::make('causer_id')
                    ->label(__('fields.causer'))
                    ->formatStateUsing(
                        fn(Activity $record): string => $record->causer->name
                    )
                    ->description(fn(Activity $record): ?string => ($id = $record->properties['switched_to_user_id'] ?? null)
                        ? __('user_switch.log', ['id' => $id])
                        : null),
                TextColumn::make('subject_id')
                    ->label(__('fields.subject'))
                    ->formatStateUsing(
                        fn(string $state, Activity $record): string => $record->subject_type . ':' . $state
                    ),
                AttributeChangesColumn::make('attribute_changes'),
                PropertiesColumn::make('properties'),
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
                SelectFilter::make('log-name')
                    ->label(__('fields.type'))
                    ->options(__('activity.log_names'))
                    ->multiple(),
                SelectFilter::make('event')
                    ->label(__('fields.event'))
                    ->options(__('activity.events'))
                    ->multiple(),
                SelectFilter::make('causer_id')
                    ->label(__('fields.causer'))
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
                    ->label(__('fields.subject_type'))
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
                            ->label(__('fields.subject_id')),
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
