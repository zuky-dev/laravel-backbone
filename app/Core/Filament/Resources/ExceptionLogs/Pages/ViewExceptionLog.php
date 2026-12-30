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
        return  __('resources.exception_logs.singular') .  ' ' . $this->record->uuid;
    }

    protected function getHeaderActions(): array
    {
        return [
            DownloadLogAction::make()
                ->label(__('logs.download'))
                ->template('core.templates.exception-log-txt')
                ->fileType('exception'),
        ];
    }
}
