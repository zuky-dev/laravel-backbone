<?php

namespace App\Core\Filament\Resources\Languages\Schemas;

use App\Core\Models\Language;
use App\Core\Services\LanguageService;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Locale;

class LanguageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Select::make('code')
                    ->label(__('resources.languages.singular'))
                    ->options(fn(?Language $record): array => self::getLanguageOptions($record))
                    ->searchable()
                    ->required()
                    ->unique()
                    ->live()
                    ->afterStateUpdated(fn(?string $state, Set $set) => $set(
                        'name',
                        $state ? app(LanguageService::class)->getNativeName($state) : null
                    ))
                    // The texts and the users refer to the code
                    ->disabledOn('edit'),
                TextInput::make('name')
                    ->label(__('fields.name'))
                    ->required()
                    ->maxLength(255),
                Toggle::make('active_be')
                    ->label(__('fields.active_be'))
                    ->disabled(fn(?Language $record): bool => $record?->isDefault() ?? false)
                    ->helperText(fn(?Language $record): ?string => $record?->isDefault() ? __('languages.default_hint') : null),
                Toggle::make('active_fe')
                    ->label(__('fields.active_fe')),
            ]);
    }

    /**
     * @return array<string, string> for example `Deutsch – nemčina (de)`
     */
    private static function getLanguageOptions(?Language $record): array
    {
        $service = app(LanguageService::class);
        $used = array_diff($service->getCodes(), [$record?->code]);

        return collect($service->getAvailable())
            ->except($used)
            ->map(fn(string $name, string $code): string => sprintf(
                '%s – %s (%s)',
                $name,
                Locale::getDisplayLanguage($code, app()->getLocale()),
                $code
            ))
            ->sort(SORT_NATURAL | SORT_FLAG_CASE)
            ->all();
    }
}
