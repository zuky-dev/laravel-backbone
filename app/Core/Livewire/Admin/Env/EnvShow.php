<?php

namespace App\Core\Livewire\Admin\Env;

use Auth;
use Illuminate\View\View;
use App\Core\Livewire\Admin\Component;
use Illuminate\Contracts\View\Factory;
use App\Core\Constants\Admin\EnvConstants;
use App\Core\Constants\Admin\Logs\ActivityLogConstants;
use App\Core\Constants\Dashboard\NotificationConstants;
use App\Core\Traits\Livewire\LivewirePasswordVerificationTrait;

class EnvShow extends Component
{
    use LivewirePasswordVerificationTrait;

    public string $password = '';

    public bool $unlocked = false;
    public bool $lockedOut = false;
    public int $lockedOutUntilTimestamp = 0;
    public int $expiresAtTimestamp = 0;

    protected $listeners = ['resetEnvViewer'];

    /**
     * Livewire abbreviation of DI __construct
     */
    public function boot(): void {}

    /**
     * Pass variables from view
     */
    public function mount(): void
    {
        if (
            $this->ratelimitAttemptsLeft(
                $this->getRatelimitKey(),
                EnvConstants::RATELIMIT_ATTEMPTS
            ) <= 0
        ) {
            $this->lockedOut = true;
            $this->lockedOutUntilTimestamp = $this->ratelimitLockEndsAt($this->getRatelimitKey())->timestamp;
        }
    }

    public function render(): Factory | View
    {
        return view('livewire.core.admin.env.env-show');
    }

    public function unlockAttempt(): void
    {
        $password = $this->pull('password');

        if ($this->unlocked) {
            $this->addNotification(
                NotificationConstants::TYPE_WARNING,
                __('admin/developer.env.show.unlock-notification.already-unlocked')
            );
            return;
        }

        if (
            $this->ratelimitAttemptsLeft(
                $this->getRatelimitKey(),
                EnvConstants::RATELIMIT_ATTEMPTS
            ) <= 0
        ) {
            $this->lockedOut = true;
            $this->lockedOutUntilTimestamp = $this->ratelimitLockEndsAt($this->getRatelimitKey())->timestamp;
            return;
        }

        $this->ratelimitHit($this->getRatelimitKey(), EnvConstants::RATELIMIT_DECAY_SECONDS);

        if ($this->verifyPassword($password)) {
            $this->lockedOut = false;
            $this->unlocked = true;

            $this->ratelimitClear($this->getRatelimitKey());

            $this->logActivity(
                ActivityLogConstants::LOG_AUDIT_LOG_NAME,
                ActivityLogConstants::LOG_AUDIT_SHOW_ENV_EVENT
            );

            $this->addNotification(
                NotificationConstants::TYPE_SUCCESS,
                __('admin/developer.env.show.unlock-notification.success')
            );

            $this->expiresAtTimestamp = now()->addMinutes(EnvConstants::ACCESS_FOR_MINUTES)->timestamp;

            return;
        }

        $attemptsCount = $this->ratelimitAttemptsLeft(
            $this->getRatelimitKey(),
            EnvConstants::RATELIMIT_ATTEMPTS
        );

        if ($attemptsCount <= 0) {
            $this->lockedOut = true;

            $lockedUntil = $this->ratelimitLockEndsAt($this->getRatelimitKey());
            $this->lockedOutUntilTimestamp = $this->ratelimitLockEndsAt($this->getRatelimitKey())->timestamp;


            $this->addNotification(
                NotificationConstants::TYPE_DANGER,
                __('admin/developer.env.show.unlock-notification.lock') . ' ' . $lockedUntil->format('d.m.Y h:i:s')
            );
        } else {
            $this->addNotification(
                NotificationConstants::TYPE_DANGER,
                __('admin/developer.env.show.unlock-notification.error') . ' ' . $attemptsCount
            );
        }
    }

    public function resetEnvViewer(): void
    {
        $this->unlocked = false;
        $this->lockedOut = false;
        $this->lockedOutUntilTimestamp = 0;
        $this->expiresAtTimestamp = 0;
    }

    private function getRatelimitKey(): string
    {
        return EnvConstants::RATELIMIT_KEY . Auth::id();
    }
}
