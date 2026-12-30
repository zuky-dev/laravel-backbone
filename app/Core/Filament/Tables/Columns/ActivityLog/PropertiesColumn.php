<?php

namespace App\Core\Filament\Tables\Columns\ActivityLog;

use App\Core\Constants\Admin\Logs\ExecutionContextConstants;
use App\Core\Models\Logs\Activity;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;

class PropertiesColumn extends TextColumn
{
    protected function setUp(): void
    {
        parent::setUp();

        $this
            ->label(__('admin/logs.activity-logs.index.columns.properties'))
            ->state(fn(Activity $record): string => class_basename($record->properties['execution']['action'] ?? '—'))
            ->tooltip(fn(Activity $record): ?string => $record->properties['execution']['action'] ?? null)
            ->icon(fn(Activity $record): Heroicon => match ($record->properties['execution']['type'] ?? null) {
                ExecutionContextConstants::TYPE_LIVEWIRE => Heroicon::Bolt,
                ExecutionContextConstants::TYPE_CONTROLLER => Heroicon::GlobeAlt,
                ExecutionContextConstants::TYPE_COMMAND => Heroicon::CommandLine,
                ExecutionContextConstants::TYPE_JOB => Heroicon::Cog6Tooth,
                default => Heroicon::QuestionMarkCircle,
            })
            ->description(fn(Activity $record): ?string => $record->projectGit
                ? $record->projectGit->branch . '@' . substr($record->projectGit->commit, 0, 8)
                : null);
    }
}
