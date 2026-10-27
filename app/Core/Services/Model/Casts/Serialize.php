<?php

namespace App\Core\Services\Model\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;

class Serialize implements CastsAttributes
{
    public function get($model, $key, $value, $attributes): string
    {
        return unserialize($value);
    }

    public function set($model, $key, $value, $attributes): mixed
    {
        return serialize($value);
    }
}
