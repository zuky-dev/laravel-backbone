<?php

namespace App\Core\Filament\Resources\DynamicConfigs\Schemas;

use App\Core\Models\DynamicConfig;
use Filament\Forms\Components\CodeEditor;
use Filament\Forms\Components\CodeEditor\Enums\Language;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Infolists\Components\CodeEntry;
use Filament\Infolists\Components\Entry;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class DynamicConfigForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components(fn(DynamicConfig $record): array => [
                Section::make()
                    ->columnSpanFull()
                    ->divided()
                    ->inlineLabel()
                    ->schema([
                        TextEntry::make('name')
                            ->label(__('admin/developer.dynamic-config.edit.code'))
                            ->copyable(),
                        self::getDefaultValueEntry($record)
                            ->label(__('admin/developer.dynamic-config.edit.default-value'))
                            ->placeholder('—'),
                        TextInput::make('label')
                            ->label(__('admin/developer.dynamic-config.edit.name'))
                            ->required()
                            ->maxLength(255)
                            ->validationMessages([
                                'required' => __('admin/developer.dynamic-config.edit.rules.label.required'),
                            ]),
                        self::getValueField($record)
                            ->label(__('admin/developer.dynamic-config.edit.value'))
                            ->required()
                            ->validationMessages([
                                'required' => __('admin/developer.dynamic-config.edit.rules.value.required'),
                            ])
                            ->formatStateUsing(fn(DynamicConfig $record): ?string => $record->strigifiedValue)
                            ->dehydrateStateUsing(fn(mixed $state): string => (string) $state),
                    ]),
            ]);
    }

    private static function getValueField(DynamicConfig $record): Field
    {
        return match ($record->type) {
            DynamicConfig::TYPE_BOOLEAN => ToggleButtons::make('value')
                ->options([
                    '1' => __('admin/developer.dynamic-config.edit.types.boolean.true'),
                    '0' => __('admin/developer.dynamic-config.edit.types.boolean.false'),
                ])
                ->colors(['1' => 'success', '0' => 'danger'])
                ->inline(),
            DynamicConfig::TYPE_INTEGER => TextInput::make('value')->integer(),
            DynamicConfig::TYPE_FLOAT => TextInput::make('value')->numeric(),
            DynamicConfig::TYPE_DATETIME => DateTimePicker::make('value'),
            DynamicConfig::TYPE_ENUM => Select::make('value')
                ->options(array_combine($record->enums ?? [], $record->enums ?? [])),
            DynamicConfig::TYPE_JSON => CodeEditor::make('value')
                ->language(Language::Json)
                ->rule('json'),
            default => TextInput::make('value'),
        };
    }

    private static function getDefaultValueEntry(DynamicConfig $record): Entry
    {
        return match ($record->type) {
            DynamicConfig::TYPE_BOOLEAN => IconEntry::make('default_value')->boolean(),
            DynamicConfig::TYPE_DATETIME => TextEntry::make('default_value')->dateTime('d.m.Y H:i:s'),
            DynamicConfig::TYPE_JSON => CodeEntry::make('default_value')
                ->state(json_decode($record->getRawOriginal('default_value') ?? 'null', true))
                ->jsonFlags(JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            default => TextEntry::make('default_value'),
        };
    }
}
