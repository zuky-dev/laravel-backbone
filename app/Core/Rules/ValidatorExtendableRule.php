<?php

namespace App\Rules;

use Illuminate\Validation\Validator;

abstract class ValidatorExtendableRule
{
    public const NAME = '';

    abstract public function validate(string $attribute, mixed $value, mixed $params, Validator $validator): bool;
}
