<?php

namespace App\Core\Filament\Resources\RequestLogs\Pages;

use App\Core\Filament\Resources\RequestLogs\RequestLogResource;
use App\Core\Filament\Actions\DownloadLogAction;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Contracts\Support\Htmlable;

class ViewRequestLog extends ViewRecord
{
    protected static string $resource = RequestLogResource::class;

    public function getTitle(): string | Htmlable
    {
        return  __('admin/logs.access-logs.show.title') .  ' ' . $this->record->uuid;
    }

    protected function getHeaderActions(): array
    {
        return [
            DownloadLogAction::make()
                ->label(__('admin/logs.access-logs.show.download'))
                ->template('core.templates.request-log-txt')
                ->fileType('request-log'),
        ];
    }
}
