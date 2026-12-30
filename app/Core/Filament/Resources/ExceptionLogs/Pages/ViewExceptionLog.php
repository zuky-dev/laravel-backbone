<?php

namespace App\Core\Filament\Resources\ExceptionLogs\Pages;

use App\Core\Filament\Actions\DownloadLogAction;
use App\Core\Filament\Resources\ExceptionLogs\ExceptionLogResource;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Contracts\Support\Htmlable;

class ViewExceptionLog extends ViewRecord
{
    protected static string $resource = ExceptionLogResource::class;

    public function getTitle(): string | Htmlable
    {
        return  __('admin/logs.exceptions.show.title') .  ' ' . $this->record->uuid;
    }

    protected function getHeaderActions(): array
    {
        return [
            DownloadLogAction::make()
                ->label(__('admin/logs.exceptions.show.download'))
                ->template('core.templates.exception-log-txt')
                ->fileType('exception'),
        ];
    }
}
