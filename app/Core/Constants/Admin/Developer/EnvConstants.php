<?php

namespace App\Core\Constants\Admin\Developer;

final class EnvConstants
{
    public const RATELIMIT_KEY = 'env-show-for-';
    public const RATELIMIT_ATTEMPTS = 3;
    public const RATELIMIT_DECAY_SECONDS = 60 * 60;

    public const ACCESS_FOR_MINUTES = 1;
}
