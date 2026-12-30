<?php

namespace App\Core\Filament\Resources\Languages\Tables;

use App\Core\Filament\Resources\Languages\LanguageResource;
use App\Core\Models\Language;
use App\Core\Support\Translation\TranslationCatalog;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class LanguagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('code')
                    ->label(__('fields.code'))
                    ->badge()
                    ->sortable(),
                TextColumn::make('name')
                    ->label(__('fields.name'))
                    ->searchable()
                    ->sortable(),
                IconColumn::make('active_be')
                    ->label(__('fields.active_be'))
                    ->boolean(),
                IconColumn::make('active_fe')
                    ->label(__('fields.active_fe'))
                    ->boolean(),
                TextColumn::make('missing')
                    ->label(__('languages.missing'))
                    ->state(fn(Language $record): int => app(TranslationCatalog::class)->countMissing($record->code))
                    ->badge()
                    ->color(fn(int $state): string => $state > 0 ? 'warning' : 'success'),
            ])
            ->recordUrl(fn(Language $record): string => self::getTranslationsUrl($record))
            ->recordActions([
                Action::make('translations')
                    ->label(__('languages.translations.action'))
                    ->icon(Heroicon::Language)
                    ->url(fn(Language $record): string => self::getTranslationsUrl($record)),
                EditAction::make(),
                DeleteAction::make()
                    ->hidden(fn(Language $record): bool => $record->isDefault()),
            ])
            ->defaultSort('name', direction: 'asc');
    }

    private static function getTranslationsUrl(Language $record): string
    {
        return LanguageResource::getUrl('translations', ['record' => $record]);
    }
}
