<?php

namespace App\Core\Rules\User;

use Auth;
use App\Core\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Validator;
use App\Core\Rules\ValidatorExtendableRule;

class MatchCurrentPasswordRule extends ValidatorExtendableRule
{
    public const NAME = 'match_current_password';

    public function validate(string $attribute, mixed $value, mixed $params, Validator $validator): bool
    {
        /**
         * @var User $user
         */
        $user = Auth::user();

        return Hash::check($value, $user->password);
    }
}
