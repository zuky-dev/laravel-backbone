<?php

namespace App\Core\Filament\Tables\Columns\ActivityLog;

use App\Core\Constants\Admin\Logs\ActivityLogConstants;
use App\Core\Models\Logs\Activity;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\RepeatableEntry\TableColumn;
use Filament\Infolists\Components\TextEntry;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Support\Facades\Lang;

class AttributeChangesColumn extends TextColumn
{
    protected function setUp(): void
    {
        parent::setUp();

        $this
            ->label(__('admin/logs.activity-logs.index.columns.changes'))
            ->state(fn(Activity $record): ?int => count($this->getChanges($record)) ?: null)
            ->formatStateUsing(fn(int $state): string => trans_choice('admin/logs.activity-logs.changes.count', $state))
            ->badge()
            ->icon(Heroicon::Eye)
            ->placeholder('—')
            ->disabledClick(fn(Activity $record): bool => $this->getChanges($record) === [])
            ->action($this->getChangesAction());
    }

    private function getChangesAction(): Action
    {
        return Action::make('showChanges')
            ->modalHeading(__('admin/logs.activity-logs.index.columns.changes'))
            ->modalDescription(fn(Activity $record): string => implode(' · ', array_filter([
                $record->causer?->displayName,
                $record->created_at?->format('d.m.Y H:i:s'),
            ])))
            ->modalIcon(Heroicon::ArrowsRightLeft)
            ->modalWidth(Width::ThreeExtraLarge)
            ->modalSubmitAction(false)
            ->modalCancelActionLabel(__('admin/logs.activity-logs.changes.close'))
            ->schema([
                RepeatableEntry::make('changes')
                    ->hiddenLabel()
                    ->state(fn(Activity $record): array => $this->getChanges($record))
                    ->table([
                        TableColumn::make(__('admin/logs.activity-logs.changes.attribute')),
                        TableColumn::make(__('admin/logs.activity-logs.changes.old')),
                        TableColumn::make(__('admin/logs.activity-logs.changes.new')),
                    ])
                    ->schema([
                        TextEntry::make('attribute')
                            ->weight(FontWeight::SemiBold),
                        TextEntry::make('old')
                            ->color('danger')
                            ->placeholder('—'),
                        TextEntry::make('new')
                            ->color('success')
                            ->placeholder('—'),
                    ]),
            ]);
    }

    /**
     * @return array<int, array{attribute: string, old: ?string, new: ?string}>
     */
    private function getChanges(Activity $record): array
    {
        if (in_array($record->event, ActivityLogConstants::IGNORE_CHANGES_DISPLAY_ON_EVENTS)) {
            return [];
        }

        $old = $record->attribute_changes['old'] ?? [];
        $new = $record->attribute_changes['attributes'] ?? [];

        return array_map(fn(string $key): array => [
            'attribute' => $this->getAttributeLabel($record->subject_type, $key),
            'old' => $this->formatValue($old[$key] ?? null),
            'new' => $this->formatValue($new[$key] ?? null),
        ], array_keys($old + $new));
    }

    private function getAttributeLabel(?string $subjectType, string $key): string
    {
        $translation = "admin/activity-log.models.{$subjectType}.values.{$key}";

        return Lang::has($translation) ? __($translation) : $key;
    }

    private function formatValue(mixed $value): ?string
    {
        return match (true) {
            is_null($value), $value === '' => null,
            is_bool($value) => $value ? '✓' : '✗',
            is_array($value) => json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            is_string($value) && preg_match('/^\d{4}-\d{2}-\d{2}[T ]\d{2}:\d{2}/', $value) === 1
            => Carbon::parse($value)->timezone(config('app.timezone'))->format('d.m.Y H:i:s'),
            default => (string) $value,
        };
    }
}
