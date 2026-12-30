<?php

namespace App\Core\Filament\Resources\Users\Schemas;

use App\Auth\Constants\AuthConstants;
use App\Core\Models\User;
use App\Core\Services\RoleService;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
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
                    ->label(__('fields.account'))
                    ->required()
                    ->maxLength(255)
                    ->unique(),
                TextInput::make('email')
                    ->label(__('fields.email'))
                    ->email()
                    ->required()
                    ->maxLength(255)
                    ->unique(),
                TextInput::make('first_name')
                    ->label(__('fields.first_name'))
                    ->default(null),
                TextInput::make('last_name')
                    ->label(__('fields.last_name'))
                    ->default(null),
                TextInput::make('title_before')
                    ->label(__('fields.title_before'))
                    ->default(null),
                TextInput::make('title_after')
                    ->label(__('fields.title_after'))
                    ->default(null),
                Select::make('roles')
                    ->label(__('fields.roles'))
                    ->multiple()
                    ->options(fn(): array => app(RoleService::class)->getAssignableRoles(auth()->user())->pluck('label', 'name')->all())
                    ->default([AuthConstants::ROLE_USER])
                    // Nobody can lock themselves out
                    ->disabled(fn(?User $record): bool => $record?->is(auth()->user()) ?? false)
                    ->helperText(fn(?User $record): ?string => $record?->is(auth()->user()) ? __('roles.own_hint') : null),
                DateTimePicker::make('email_verified_at')
                    ->label(__('fields.email_verified_at')),
                TextInput::make('password')
                    ->label(__('fields.password'))
                    ->password()
                    ->revealable()
                    ->autocomplete('new-password')
                    ->rule(Password::default())
                    // Empty password on edit means no change
                    ->required(fn(string $operation): bool => $operation === 'create')
                    ->dehydrated(fn(?string $state): bool => filled($state))
                    ->helperText(fn(string $operation): ?string => $operation === 'edit' ? __('users.password_hint') : null),
            ]);
    }
}
