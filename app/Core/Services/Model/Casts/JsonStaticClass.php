<?php

namespace App\Core\Services\Model\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;

class JsonStaticClass implements CastsAttributes
{
    public function get($model, $key, $value, $attributes): mixed
    {
        $object = json_decode($value, true);

        return new ($object['class'])(...$object['data']);
    }

    public function set($model, $key, $value, $attributes): string
    {
        return json_encode([
            'class' => $value::class,
            'data' => $value->toArray()
        ]);
    }
}
