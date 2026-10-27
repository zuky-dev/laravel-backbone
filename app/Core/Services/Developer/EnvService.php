<?php

namespace App\Core\Services\Developer;

class EnvService
{
    public static function getEnv(): array
    {
        return $_ENV;
    }
}
