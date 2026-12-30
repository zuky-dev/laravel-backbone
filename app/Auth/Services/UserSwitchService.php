<?php

namespace App\Auth\Services;

use App\Auth\Constants\AuthConstants;
use App\Core\Constants\Admin\Logs\ActivityLogConstants;
use App\Core\Enums\UserSettingEnum;
use App\Core\Models\User;
use App\Core\Services\Logs\ActivityLogService;
use Illuminate\Support\Carbon;
use Spatie\Activitylog\Support\CauserResolver;

/**
 * A super admin sees the system as another user
 *
 * The session still belongs to the super admin. Every request finds the switch in the settings and only replaces the user
 * of the guard, see the `SwitchUser` middleware. The activity log keeps the super admin as the causer.
 */
class UserSwitchService
{
    /**
     * The super admin, filled only while the guard has the other user
     */
    private ?User $realUser = null;

    public function __construct(private readonly CauserResolver $causers) {}

    /**
     * The person who is really signed in
     */
    public function getRealUser(): ?User
    {
        return $this->realUser ?? auth()->user();
    }

    public function isSwitched(): bool
    {
        return $this->realUser !== null;
    }

    public function getSwitchedSince(): ?Carbon
    {
        $since = $this->realUser?->getSetting(UserSettingEnum::SWITCHED_SINCE);

        return $since === null ? null : Carbon::parse($since);
    }

    public function canSwitch(?User $user): bool
    {
        return $user !== null && !$this->isSwitched() && $user->can(AuthConstants::CAN_SUPERADMIN);
    }

    public function start(User $target): void
    {
        $user = $this->getRealUser();

        abort_unless($this->canSwitch($user), 403);
        abort_if($target->is($user) || $target->trashed(), 422);

        $user->saveSettings([
            UserSettingEnum::SWITCHED_TO_USER_ID->value => $target->getKey(),
            UserSettingEnum::SWITCHED_SINCE->value => now()->toIso8601String(),
        ]);

        $this->log(ActivityLogConstants::LOG_AUDIT_USER_SWITCH_START, $target);
    }

    public function stop(): void
    {
        $target = $this->isSwitched() ? auth()->user() : null;
        $this->restore();

        $user = $this->getRealUser();

        if ($user?->getSetting(UserSettingEnum::SWITCHED_TO_USER_ID) === null) {
            return;
        }

        $this->clear($user);

        if ($target instanceof User) {
            $this->log(ActivityLogConstants::LOG_AUDIT_USER_SWITCH_STOP, $target);
        }
    }

    /**
     * Replaces the user of the guard according to the settings of the signed in user
     */
    public function apply(): void
    {
        $user = auth()->user();

        if ($this->isSwitched() || !$user instanceof User) {
            return;
        }

        $targetId = $user->getSetting(UserSettingEnum::SWITCHED_TO_USER_ID);

        if ($targetId === null) {
            return;
        }

        $target = User::query()->find($targetId);

        // The permission could be taken away or the user deleted in the meantime
        if ($target === null || $target->is($user) || !$this->canSwitch($user)) {
            $this->clear($user);

            return;
        }

        $this->realUser = $user;
        $this->causers->setCauser($user);
        auth()->setUser($target);
    }

    /**
     * Gives the super admin back to the guard, the switch stays in the settings
     */
    public function restore(): void
    {
        if ($this->realUser === null) {
            return;
        }

        auth()->setUser($this->realUser);
        $this->causers->setCauser(null);
        $this->realUser = null;
    }

    private function clear(User $user): void
    {
        $user->saveSettings([
            UserSettingEnum::SWITCHED_TO_USER_ID->value => null,
            UserSettingEnum::SWITCHED_SINCE->value => null,
        ]);
    }

    private function log(string $event, User $target): void
    {
        ActivityLogService::log(ActivityLogConstants::LOG_AUDIT_LOG_NAME, $event, $target);
    }
}
