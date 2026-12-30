<?php

namespace App\Core\Filament\Widgets;

use App\Core\Constants\Admin\Logs\ActivityLogConstants;
use App\Core\Filament\Tables\Columns\ActivityLog\AttributeChangesColumn;
use App\Core\Models\Logs\Activity;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\HtmlString;
use Livewire\Attributes\Locked;

class ActivityLogGlance extends TableWidget
{
    protected static bool $isDiscovered = false;

    protected int | string | array $columnSpan = 'full';

    #[Locked]
    public ?string $modelClass = null;

    #[Locked]
    public ?string $modelId = null;

    #[Locked]
    public ?string $logName = null;

    #[Locked]
    public ?string $logEvent = null;

    public function table(Table $table): Table
    {
        $isDefaultLog = blank($this->logName) || $this->logName === ActivityLogConstants::DEFAULT_LOG_NAME;

        return $table
            ->heading(__('admin/logs.activity-logs.glance.title'))
            ->query(fn(): Builder => Activity::query()
                ->with('causer')
                ->when($this->modelClass, fn(Builder $query, string $class) => $query->where('subject_type', $class))
                ->when($this->modelId, fn(Builder $query, string $id) => $query->where('subject_id', $id))
                ->when($this->logName, fn(Builder $query, string $name) => $query->where('log_name', $name))
                ->when($this->logEvent, fn(Builder $query, string $event) => $query->where('event', $event)))
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('subject_id')
                    ->label(__('admin/logs.activity-logs.index.columns.subject'))
                    ->visible($isDefaultLog && (blank($this->modelClass) || filled($this->modelId))),
                TextColumn::make('event')
                    ->label(__('admin/logs.activity-logs.index.columns.description'))
                    ->formatStateUsing(fn(string $state, Activity $record): string => __(
                        'admin/activity-log.values.description.' . $state,
                        [
                            'name' => $record->causer?->displayName ?? __('admin/user.unknown'),
                            'id' => $record->subject_id,
                        ],
                    )),
                AttributeChangesColumn::make('attribute_changes')
                    ->visible($isDefaultLog),
                TextColumn::make('created_at')
                    ->label(__('admin/logs.activity-logs.index.columns.created-at'))
                    ->dateTime(),
            ])
            ->paginated([5])
            ->defaultPaginationPageOption(5);
    }
}
