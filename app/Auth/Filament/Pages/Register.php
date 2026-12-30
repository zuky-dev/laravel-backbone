<?php

namespace App\Auth\Filament\Pages;

use App\Auth\Constants\AuthConstants;
use App\Core\Models\User;
use Filament\Auth\Pages\Register as BaseRegister;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;
use SensitiveParameter;

class Register extends BaseRegister
{
    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                $this->getAccountFormComponent(),
                $this->getEmailFormComponent()
                    ->label(__('auth.form.email'))
                    ->validationMessages([
                        'required' => __('auth.rules.email.required'),
                        'email' => __('auth.rules.email.email'),
                        'unique' => __('auth.rules.email.unique'),
                    ]),
                $this->getPasswordFormComponent()
                    ->validationMessages([
                        'required' => __('auth.rules.password.required'),
                        'same' => __('auth.rules.passwordConfirm.same'),
                    ]),
                $this->getPasswordConfirmationFormComponent()
                    ->validationMessages([
                        'required' => __('auth.rules.passwordConfirm.required_with'),
                    ]),
            ]);
    }

    protected function handleRegistration(#[SensitiveParameter] array $data): Model
    {
        $user = new User([
            'account' => $data['account'],
            'email' => $data['email'],
        ]);

        // `password` is not fillable on the User model, the form has already hashed it
        $user->setAttribute('password', $data['password']);
        $user->save();

        $user->assignRole(AuthConstants::ROLE_USER);

        return $user;
    }

    private function getAccountFormComponent(): Component
    {
        return TextInput::make('account')
            ->label(__('auth.form.account'))
            ->required()
            ->maxLength(255)
            ->unique($this->getUserModel())
            ->validationMessages([
                'required' => __('auth.rules.account.required'),
                'unique' => __('auth.rules.account.unique'),
            ])
            ->autofocus();
    }
}
