<?php

namespace App\Core\Filament\Resources\Languages\Pages;

use App\Core\Constants\Admin\Logs\ActivityLogConstants;
use App\Core\Filament\Resources\Languages\LanguageResource;
use App\Core\Filament\Widgets\ActivityLogGlance;
use App\Core\Models\Language;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListLanguages extends ListRecords
{
    protected static string $resource = LanguageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label(__('languages.create'))
                ->modalHeading(__('languages.create'))
                ->createAnother(false)
                ->successRedirectUrl(fn(Language $record): string => LanguageResource::getUrl('translations', ['record' => $record])),
        ];
    }

    protected function getFooterWidgets(): array
    {
        return [
            ActivityLogGlance::make([
                'logName' => ActivityLogConstants::DEFAULT_LOG_NAME,
                'modelClass' => Language::class,
            ]),
        ];
    }
}
