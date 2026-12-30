<?php

namespace App\Core\Filament\Actions;

use App\Core\Constants\Admin\Logs\ActivityLogConstants;
use App\Core\Models\Logs\AbstractTelescopeEntry;
use App\Core\Traits\General\ActivityLogTrait;
use Closure;
use Filament\Actions\Action;
use Filament\Support\Icons\Heroicon;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DownloadLogAction extends Action
{
    use ActivityLogTrait;

    protected string | Closure | null $template = null;

    protected string | Closure | null $fileType = null;

    public static function getDefaultName(): ?string
    {
        return 'download';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this
            ->icon(Heroicon::DocumentArrowDown)
            ->action(function (AbstractTelescopeEntry $record): StreamedResponse {
                $template = $this->getTemplate();

                $response = response()->streamDownload(
                    function () use ($record, $template): void {
                        echo view($template, ['log' => $record])->render();
                    },
                    $this->getFileName($record),
                );

                $this->logActivity(
                    ActivityLogConstants::LOG_AUDIT_LOG_NAME,
                    ActivityLogConstants::LOG_AUDIT_DOWNLOAD_LOG,
                    $record,
                );

                return $response;
            });
    }

    /**
     * Blade view that renders the log as text, e.g. core.templates.exception-log-txt
     */
    public function template(string | Closure $template): static
    {
        $this->template = $template;

        return $this;
    }

    public function getTemplate(): string
    {
        return $this->evaluate($this->template);
    }

    /**
     * Part of the file name after the app name, e.g. exception, info-log, request-log
     */
    public function fileType(string | Closure $fileType): static
    {
        $this->fileType = $fileType;

        return $this;
    }

    public function getFileType(): string
    {
        return $this->evaluate($this->fileType);
    }

    public function getFileName(AbstractTelescopeEntry $record): string
    {
        return config('app.name') .
            '-' . $this->getFileType() .
            '-' . $record->reference .
            '-at-' . $record->createdAt->format('Y-m-d') .
            '.txt';
    }
}
