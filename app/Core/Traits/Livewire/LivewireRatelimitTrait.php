<?php

namespace App\Core\Traits\Livewire;

use RateLimiter;
use Carbon\Carbon;

trait LivewireRatelimitTrait
{
    protected function ratelimitHit(string $key, int $decayInSeconds): void
    {
        RateLimiter::hit($key, $decayInSeconds);
    }

    protected function ratelimitClear(string $key): void
    {
        RateLimiter::clear($key);
    }

    protected function ratelimitAttemptsLeft(string $key, int $attempts): int
    {
        if (RateLimiter::tooManyAttempts($key, $attempts)) {
            return 0;
        }

        return $attempts - RateLimiter::attempts($key);
    }

    protected function ratelimitLockEndsAt(string $key): Carbon
    {
        return now()->addSeconds(RateLimiter::availableIn($key));
    }
}
