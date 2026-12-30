<?php

namespace App\Core\Filament\Resources\Permissions\Schemas;

use App\Core\Filament\Schemas\Components\TranslatableTabs;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PermissionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                TranslatableTabs::make(fn(string $code): array => [
                    TextInput::make("title.$code")
                        ->label(__('fields.title'))
                        ->maxLength(255),
                    Textarea::make("description.$code")
                        ->label(__('fields.description'))
                        ->rows(2)
                        ->maxLength(500),
                ], required: ['title']),
            ]);
    }
}
