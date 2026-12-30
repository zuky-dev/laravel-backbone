<?php

namespace App\Core\Filament\Resources\Roles\Schemas;

use App\Core\Filament\Schemas\Components\TranslatableTabs;
use App\Core\Models\Role;
use App\Core\Services\LanguageService;
use App\Core\Services\RoleService;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class RoleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                TranslatableTabs::make(fn(string $code): array => [
                    self::getTitleInput($code),
                    Textarea::make("description.$code")
                        ->label(__('fields.description'))
                        ->rows(2)
                        ->maxLength(500),
                ], required: ['title']),
                Section::make()
                    ->schema([
                        TextInput::make('name')
                            ->label(__('roles.code'))
                            ->helperText(__('roles.code_hint'))
                            ->required()
                            ->maxLength(100)
                            ->regex('/^[a-z0-9]+(-[a-z0-9]+)*$/')
                            ->validationMessages(['regex' => __('roles.code_format')])
                            ->unique()
                            // The source code and the users refer to it
                            ->disabledOn('edit'),
                    ]),
                Section::make(__('fields.permissions'))
                    ->description(fn(?Role $record): ?string => $record?->isBasic() ? __('roles.basic_hint') : null)
                    ->schema([
                        self::getPermissionsInput(),
                    ]),
            ]);
    }

    /**
     * Name in the default language suggests the code of a new role, until the code is changed by hand
     */
    private static function getTitleInput(string $code): TextInput
    {
        $input = TextInput::make("title.$code")
            ->label(__('fields.title'))
            ->maxLength(255);

        if ($code !== app(LanguageService::class)->getDefaultLocale()) {
            return $input;
        }

        return $input
            ->live(onBlur: true)
            ->afterStateUpdated(function (?string $state, ?string $old, Get $get, Set $set, string $operation): void {
                if ($operation === 'create' && (string) $get('name') === Str::slug((string) $old)) {
                    $set('name', Str::slug((string) $state));
                }
            });
    }

    private static function getPermissionsInput(): CheckboxList
    {
        $service = app(RoleService::class);
        $permissions = $service->getPermissions();

        return CheckboxList::make('permissions')
            ->hiddenLabel()
            ->validationAttribute(__('fields.permissions'))
            ->options($permissions->pluck('label', 'name')->all())
            ->descriptions($permissions->pluck('description', 'name')->filter()->all())
            ->disableOptionWhen(fn(string $value, ?Role $record): bool => !$service->canGrant(auth()->user(), $value)
                || in_array($value, $service->getRequiredPermissions($record), true))
            // A checked option which is disabled is sent too, `RoleService` keeps what cannot be changed
            ->in($permissions->pluck('name')->all())
            ->columns(['md' => 2]);
    }
}
