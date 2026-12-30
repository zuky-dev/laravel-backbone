<?php

namespace App\Core\Filament\Pages;

use App\Auth\Constants\AuthConstants;
use App\Core\Filament\Widgets\ActivityLogGlance;
use App\Core\Models\User;
use App\Core\Services\UserService;
use Filament\Actions\Action;
use Filament\Auth\Pages\EditProfile as BaseEditProfile;
use Filament\Facades\Filament;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\RepeatableEntry\TableColumn;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Width;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use SensitiveParameter;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\FusedGroup;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Support\Enums\FontWeight;

class EditProfile extends BaseEditProfile
{
    public function getSubheading(): string
    {
        /** @var User $user */
        $user = $this->getUser();

        $roles = $user->getRoleNames()
            ->reject(AuthConstants::ROLE_USER)
            ->map(fn(string $role): string => __('auth.roles.' . $role));

        return collect([$user->displayName, ...$roles])->implode(' · ');
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->inlineLabel(false)
            ->components([
                Section::make(__('admin/user.profile.title'))
                    ->footerActions($this->getFormActions())
                    ->schema([
                        Group::make([
                            FusedGroup::make([
                                $this->getNameInput('title_before', 'titleBefore')->columnSpan(['sm' => 2]),
                                $this->getNameInput('first_name', 'firstName')->columnSpan(['sm' => 4]),
                                $this->getNameInput('last_name', 'lastName')->columnSpan(['sm' => 4]),
                                $this->getNameInput('title_after', 'titleAfter')->columnSpan(['sm' => 2]),
                            ])
                                ->label(__('admin/user.profile.fullName'))
                                ->columns(['sm' => 12]),
                            $this->getEmailFormComponent()
                                ->label(__('auth.form.email'))
                                ->validationMessages([
                                    'required' => __('auth.rules.email.required'),
                                    'email' => __('auth.rules.email.email'),
                                    'unique' => __('auth.rules.email.unique'),
                                ]),
                            $this->getCurrentPasswordInput('emailPassword')
                                ->label(__('auth.form.password'))
                                ->belowContent(__('admin/user.profile.alerts.emailPassword'))
                                ->required()
                                ->visible(fn(Get $get): bool => $get('email') !== $this->getUser()->getAttributeValue('email')),
                        ])
                            ->columnSpanFull(),
                        Section::make(__('admin/user.profile.passwords.title'))
                            ->secondary()
                            ->compact()
                            ->collapsed()
                            ->schema([
                                $this->getCurrentPasswordInput('currentPassword')
                                    ->label(__('admin/user.profile.passwords.form.old'))
                                    ->required(fn(Get $get): bool => filled($get('password'))),
                                $this->getPasswordFormComponent()
                                    ->label(__('admin/user.profile.passwords.form.new'))
                                    ->required(fn(Get $get): bool => filled($get('passwordConfirmation')))
                                    ->validationMessages([
                                        'required' => __('auth.rules.password.required'),
                                        'same' => __('auth.rules.passwordConfirm.same'),
                                    ]),
                                $this->getPasswordConfirmationFormComponent()
                                    ->label(__('admin/user.profile.passwords.form.newConfirm'))
                                    ->visible()
                                    ->required(fn(Get $get): bool => filled($get('password')))
                                    ->validationMessages([
                                        'required' => __('auth.rules.passwordConfirm.required_with'),
                                    ]),
                            ])
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->columns(['xl' => 2])
            ->components([
                $this->getFormContentComponent(),
                $this->getSessionsSection(),
            ]);
    }

    public function getFormContentComponent(): Component
    {
        return Form::make([EmbeddedSchema::make('form')])
            ->id('form')
            ->livewireSubmitHandler('save');
    }

    protected function getFooterWidgets(): array
    {
        return [
            ActivityLogGlance::make([
                'modelClass' => User::class,
                'modelId' => (string) $this->getUser()->getKey(),
            ]),
        ];
    }

    protected function handleRecordUpdate(Model $record, #[SensitiveParameter] array $data): Model
    {
        // `password` is not fillable on the User model, so `fill()` would silently skip it
        if (filled($data['password'] ?? null)) {
            $record->setAttribute('password', $data['password']);
        }

        return parent::handleRecordUpdate($record, Arr::except($data, 'password'));
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return __('admin/user.profile.alerts.update');
    }

    protected function afterSave(): void
    {
        $this->data['currentPassword'] = null;
        $this->data['emailPassword'] = null;
    }

    private function getCurrentPasswordInput(string $name): TextInput
    {
        return TextInput::make($name)
            ->password()
            ->revealable()
            ->autocomplete('current-password')
            ->rule('bail')
            ->string()
            ->currentPassword(guard: Filament::getAuthGuard())
            ->dehydrated(false)
            ->validationMessages($this->getCurrentPasswordMessages());
    }

    private function getNameInput(string $name, string $translationKey): TextInput
    {
        return TextInput::make($name)
            ->label(__('admin/user.profile.' . $translationKey))
            ->placeholder(__('admin/user.profile.' . $translationKey))
            ->maxLength(255);
    }

    private function getSessionsSection(): Component
    {
        return Section::make(__('admin/user.profile.sessions.title'))
            ->key('sessions')
            ->extraAttributes(['class' => 'fi-profile-sessions'])
            ->headerActions([$this->getLogoutSessionsAction()])
            ->schema([
                RepeatableEntry::make('sessions')
                    ->hiddenLabel()
                    ->state(fn(): array => app(UserService::class)->getCurrentSessions()
                        ->map(fn(object $session): array => [
                            'device' => implode(' · ', array_filter([$session->device['platform'], $session->device['browser']])),
                            'details' => implode(' · ', array_filter([$session->ip_address, $session->last_active])),
                            'is_current_device' => $session->is_current_device,
                        ])
                        ->all())
                    ->columns(['default' => 3])
                    ->schema([
                        TextEntry::make('device')
                            ->hiddenLabel()
                            ->placeholder('—')
                            ->weight(FontWeight::SemiBold)
                            ->columnSpan(['default' => 2]),
                        TextEntry::make('is_current_device')
                            ->hiddenLabel()
                            ->formatStateUsing(fn(): string => __('admin/user.profile.sessions.columns.current'))
                            ->badge()
                            ->color('success')
                            ->alignEnd()
                            ->visible(fn(Get $get): bool => (bool) $get('is_current_device')),
                        TextEntry::make('details')
                            ->hiddenLabel()
                            ->color('gray')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    private function getLogoutSessionsAction(): Action
    {
        return Action::make('logoutSessions')
            ->label(__('admin/user.profile.sessions.form.show'))
            ->color('danger')
            ->rateLimit(5)
            ->modalWidth(Width::Medium)
            ->modalSubmitActionLabel(__('admin/user.profile.sessions.form.confirm'))
            ->schema([
                TextInput::make('password')
                    ->label(__('auth.form.password'))
                    ->password()
                    ->autocomplete('current-password')
                    ->required()
                    ->currentPassword(guard: Filament::getAuthGuard())
                    ->validationMessages($this->getCurrentPasswordMessages()),
            ])
            ->action(function (#[SensitiveParameter] array $data): void {
                app(UserService::class)->deleteOtherSessions($data['password']);

                // The password was rehashed, keep the current session signed in
                session()->put('password_hash_' . Filament::getAuthGuard(), $this->getUser()->getAuthPassword());

                Notification::make()
                    ->title(__('admin/user.profile.alerts.sessions'))
                    ->success()
                    ->send();
            });
    }

    /**
     * @return array<string, string>
     */
    private function getCurrentPasswordMessages(): array
    {
        return [
            'required' => __('auth.rules.password.required'),
            'current_password' => __('auth.rules.password.match_current_password'),
        ];
    }
}
