<?php

namespace App\Core\Services;

class EnvService
{
    public static function getEnv(): array
    {
        return $_ENV;
    }
}
