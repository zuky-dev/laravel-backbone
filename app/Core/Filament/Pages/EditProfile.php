<?php

namespace App\Core\Filament\Pages;

use App\Auth\Constants\AuthConstants;
use App\Core\Filament\Widgets\ActivityLogGlance;
use App\Core\Models\Role;
use App\Core\Models\User;
use App\Core\Services\UserService;
use Filament\Actions\Action;
use Filament\Auth\Pages\EditProfile as BaseEditProfile;
use Filament\Facades\Filament;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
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
use Illuminate\Support\Str;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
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

        $roles = $user->roles
            ->reject(fn(Role $role): bool => $role->name === AuthConstants::ROLE_USER)
            ->map(fn(Role $role): string => $role->label);

        return collect([$user->displayName, ...$roles])->implode(' · ');
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->inlineLabel(false)
            ->components([
                Section::make(__('profile.title'))
                    ->footerActions($this->getFormActions())
                    ->schema([
                        Group::make([
                            $this->getAvatarInput(),
                            FusedGroup::make([
                                $this->getNameInput('title_before')->columnSpan(['sm' => 2]),
                                $this->getNameInput('first_name')->columnSpan(['sm' => 4]),
                                $this->getNameInput('last_name')->columnSpan(['sm' => 4]),
                                $this->getNameInput('title_after')->columnSpan(['sm' => 2]),
                            ])
                                ->label(__('fields.full_name'))
                                ->columns(['sm' => 12]),
                            $this->getEmailFormComponent()
                                ->label(__('fields.email')),
                            $this->getCurrentPasswordInput('emailPassword')
                                ->label(__('fields.password'))
                                ->belowContent(__('profile.email_password_hint'))
                                ->required()
                                ->visible(fn(Get $get): bool => $get('email') !== $this->getUser()->getAttributeValue('email')),
                        ])
                            ->columnSpanFull(),
                        Section::make(__('profile.change_password'))
                            ->secondary()
                            ->compact()
                            ->collapsed()
                            ->schema([
                                $this->getCurrentPasswordInput('currentPassword')
                                    ->label(__('fields.current_password'))
                                    ->required(fn(Get $get): bool => filled($get('password'))),
                                $this->getPasswordFormComponent()
                                    ->label(__('fields.new_password'))
                                    ->required(fn(Get $get): bool => filled($get('passwordConfirmation')))
                                    ->validationMessages([
                                        'same' => __('users.passwords_differ'),
                                    ]),
                                $this->getPasswordConfirmationFormComponent()
                                    ->label(__('fields.new_password_confirmation'))
                                    ->visible()
                                    ->required(fn(Get $get): bool => filled($get('password'))),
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
        return __('profile.updated');
    }

    protected function afterSave(): void
    {
        $this->data['currentPassword'] = null;
        $this->data['emailPassword'] = null;

        // The picture and the name in the user menu
        $this->dispatch('refresh-topbar');
    }

    private function getAvatarInput(): SpatieMediaLibraryFileUpload
    {
        return SpatieMediaLibraryFileUpload::make('avatar')
            ->label(__('fields.avatar'))
            ->hiddenLabel()
            ->alignCenter()
            ->collection(User::MEDIA_AVATAR)
            ->disk('public')
            ->visibility('public')
            ->avatar()
            ->imageEditor()
            ->circleCropper()
            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
            ->maxSize(5 * 1024)
            // The extension comes from the content, the name of the uploaded file is not trusted
            ->getUploadedFileNameForStorageUsing(
                fn(TemporaryUploadedFile $file): string => Str::ulid() . '.' . $file->guessExtension()
            )
            ->belowContent(Schema::center(__('profile.avatar_hint')));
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
            ->dehydrated(false);
    }

    private function getNameInput(string $name): TextInput
    {
        return TextInput::make($name)
            ->label(__('fields.' . $name))
            ->placeholder(__('fields.' . $name))
            ->maxLength(255);
    }

    private function getSessionsSection(): Component
    {
        return Section::make(__('profile.sessions.title'))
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
                            ->formatStateUsing(fn(): string => __('profile.sessions.current'))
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
            ->label(__('profile.sessions.logout'))
            ->color('danger')
            ->rateLimit(5)
            ->modalWidth(Width::Medium)
            ->modalSubmitActionLabel(__('profile.sessions.logout_confirm'))
            ->schema([
                TextInput::make('password')
                    ->label(__('fields.password'))
                    ->password()
                    ->autocomplete('current-password')
                    ->required()
                    ->currentPassword(guard: Filament::getAuthGuard()),
            ])
            ->action(function (#[SensitiveParameter] array $data): void {
                app(UserService::class)->deleteOtherSessions($data['password']);

                // The password was rehashed, keep the current session signed in
                session()->put('password_hash_' . Filament::getAuthGuard(), $this->getUser()->getAuthPassword());

                Notification::make()
                    ->title(__('profile.sessions.logged_out'))
                    ->success()
                    ->send();
            });
    }
}
