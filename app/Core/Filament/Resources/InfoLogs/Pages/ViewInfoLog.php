<?php

namespace App\Core\Filament\Resources\InfoLogs\Pages;

use App\Core\Filament\Actions\DownloadLogAction;
use App\Core\Filament\Resources\InfoLogs\InfoLogResource;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Contracts\Support\Htmlable;

class ViewInfoLog extends ViewRecord
{
    protected static string $resource = InfoLogResource::class;

    public function getTitle(): string | Htmlable
    {
        return  __('admin/logs.info-logs.show.title') .  ' ' . $this->record->uuid;
    }

    protected function getHeaderActions(): array
    {
        return [
            DownloadLogAction::make()
                ->label(__('admin/logs.info-logs.show.download'))
                ->template('core.templates.info-log-txt')
                ->fileType('info-log'),
        ];
    }
}
