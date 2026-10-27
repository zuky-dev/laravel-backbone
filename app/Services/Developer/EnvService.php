<?php

namespace App\Services\Developer;

class EnvService
{
    public static function getEnv(): array
    {
        return $_ENV;
    }
}
