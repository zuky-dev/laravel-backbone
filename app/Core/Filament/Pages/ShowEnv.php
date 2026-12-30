<?php

namespace App\Core\Filament\Pages;

use App\Auth\Constants\AuthConstants;
use App\Auth\Services\AuthService;
use App\Core\Constants\Admin\EnvConstants;
use App\Core\Constants\Admin\Logs\ActivityLogConstants;
use App\Core\Enums\Admin\NavigationGroupsEnum;
use App\Core\Filament\Widgets\ActivityLogGlance;
use App\Core\Services\EnvService;
use App\Core\Traits\General\ActivityLogTrait;
use App\Core\Traits\Livewire\LivewireRatelimitTrait;
use BackedEnum;
use Closure;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\CodeEntry;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\EmptyState;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Livewire\Attributes\Locked;
use Phiki\Grammar\Grammar;
use UnitEnum;

class ShowEnv extends Page
{
    use ActivityLogTrait;
    use LivewireRatelimitTrait;

    protected static ?string $slug = 'env';

    protected static string | BackedEnum | null $navigationIcon = Heroicon::LockClosed;

    protected static string | UnitEnum | null $navigationGroup = NavigationGroupsEnum::DEVELOPER;

    #[Locked]
    public int $unlockedUntil = 0;

    public static function canAccess(): bool
    {
        return auth()->user()?->can(AuthConstants::CAN_SUPERADMIN) ?? false;
    }

    public static function getNavigationLabel(): string
    {
        return __('navigation.admin.dropdown.env');
    }

    public function getTitle(): string
    {
        return __('admin/developer.env.show.title');
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            $this->getEnvSection()
                ->visible(fn(): bool => $this->isUnlocked()),
            $this->getLockedOutState()
                ->visible(fn(): bool => ! $this->isUnlocked() && $this->isLockedOut()),
            $this->getUnlockState()
                ->visible(fn(): bool => ! $this->isUnlocked() && ! $this->isLockedOut()),
        ]);
    }

    /**
     * Called by the timers when they expire
     */
    public function lock(): void
    {
        $this->unlockedUntil = 0;
    }

    public function unlockAction(): Action
    {
        return Action::make('unlock')
            ->label(__('admin/developer.env.show.unlock'))
            ->icon(Heroicon::LockOpen)
            ->modalWidth(Width::Medium)
            ->modalSubmitActionLabel(__('admin/developer.env.show.unlock'))
            ->schema([
                TextInput::make('password')
                    ->label(__('auth.form.password'))
                    ->password()
                    ->autocomplete('current-password')
                    ->required(),
            ])
            ->action(fn(array $data, Action $action) => $this->attemptUnlock($data['password'], $action));
    }

    protected function getFooterWidgets(): array
    {
        return [
            ActivityLogGlance::make([
                'logName' => ActivityLogConstants::LOG_AUDIT_LOG_NAME,
                'logEvent' => ActivityLogConstants::LOG_AUDIT_SHOW_ENV_EVENT,
            ]),
        ];
    }

    private function attemptUnlock(string $password, Action $action): void
    {
        if ($this->isLockedOut()) {
            return;
        }

        $this->ratelimitHit($this->getUnlockRatelimitKey(), EnvConstants::RATELIMIT_DECAY_SECONDS);

        if (app(AuthService::class)->checkPassword($password)) {
            $this->ratelimitClear($this->getUnlockRatelimitKey());
            $this->unlockedUntil = now()->addMinutes(EnvConstants::ACCESS_FOR_MINUTES)->timestamp;

            $this->logActivity(
                ActivityLogConstants::LOG_AUDIT_LOG_NAME,
                ActivityLogConstants::LOG_AUDIT_SHOW_ENV_EVENT
            );

            Notification::make()
                ->title(__('admin/developer.env.show.unlock-notification.success'))
                ->success()
                ->send();

            return;
        }

        $attemptsLeft = $this->getAttemptsLeft();

        if ($attemptsLeft <= 0) {
            Notification::make()
                ->title(__('admin/developer.env.show.unlock-notification.lock') . ' '
                    . $this->ratelimitLockEndsAt($this->getUnlockRatelimitKey())->format('d.m.Y H:i:s'))
                ->danger()
                ->send();

            return;
        }

        Notification::make()
            ->title(__('admin/developer.env.show.unlock-notification.error') . ' ' . $attemptsLeft)
            ->danger()
            ->send();

        $action->halt();
    }

    private function getUnlockState(): EmptyState
    {
        return EmptyState::make(__('admin/developer.env.show.title'))
            ->icon(Heroicon::LockClosed)
            ->footer([$this->unlockAction()]);
    }

    private function getLockedOutState(): EmptyState
    {
        return EmptyState::make(__('admin/developer.env.show.locked-out'))
            ->icon(Heroicon::NoSymbol)
            ->iconColor('danger')
            ->footer([
                $this->getTimer(
                    __('admin/developer.env.show.locked-out-till'),
                    'hh:mm:ss',
                    fn(): int => $this->ratelimitLockEndsAt($this->getUnlockRatelimitKey())->timestamp,
                ),
            ]);
    }

    private function getEnvSection(): Section
    {
        return Section::make()
            ->schema([
                $this->getTimer(
                    __('admin/developer.env.show.unlock-till-text'),
                    'mm:ss',
                    fn(): int => $this->unlockedUntil,
                ),
                CodeEntry::make('env')
                    ->hiddenLabel()
                    ->grammar(Grammar::Dotenv)
                    ->state(fn(): string => collect(EnvService::getEnv())
                        ->map(fn(mixed $value, string $key): string => $key . '="' . $value . '"')
                        ->implode("\n")),
            ]);
    }

    private function getTimer(string $label, string $format, Closure $to): View
    {
        return View::make('core.filament.pages.env-timer')
            ->viewData(fn(): array => ['label' => $label, 'format' => $format, 'to' => $to()]);
    }

    private function isUnlocked(): bool
    {
        return $this->unlockedUntil > now()->timestamp;
    }

    private function isLockedOut(): bool
    {
        return $this->getAttemptsLeft() <= 0;
    }

    private function getAttemptsLeft(): int
    {
        return $this->ratelimitAttemptsLeft($this->getUnlockRatelimitKey(), EnvConstants::RATELIMIT_ATTEMPTS);
    }

    private function getUnlockRatelimitKey(): string
    {
        return EnvConstants::RATELIMIT_KEY . auth()->id();
    }
}
