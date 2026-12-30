<?php

namespace App\Core\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rules\Password;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('account')
                    ->label(__('auth.form.account'))
                    ->required()
                    ->maxLength(255)
                    ->unique(),
                TextInput::make('email')
                    ->label(__('auth.form.email'))
                    ->email()
                    ->required()
                    ->maxLength(255)
                    ->unique(),
                TextInput::make('first_name')
                    ->label(__('admin/user.profile.firstName'))
                    ->default(null),
                TextInput::make('last_name')
                    ->label(__('admin/user.profile.lastName'))
                    ->default(null),
                TextInput::make('title_before')
                    ->label(__('admin/user.profile.titleBefore'))
                    ->default(null),
                TextInput::make('title_after')
                    ->label(__('admin/user.profile.titleAfter'))
                    ->default(null),
                DateTimePicker::make('email_verified_at')
                    ->label(__('admin/user.index.columns.email-verified-at')),
                TextInput::make('password')
                    ->label(__('auth.form.password'))
                    ->password()
                    ->revealable()
                    ->autocomplete('new-password')
                    ->rule(Password::default())
                    // Empty password on edit means no change
                    ->required(fn(string $operation): bool => $operation === 'create')
                    ->dehydrated(fn(?string $state): bool => filled($state))
                    ->helperText(fn(string $operation): ?string => $operation === 'edit' ? __('admin/user.edit.password-hint') : null),
            ]);
    }
}
