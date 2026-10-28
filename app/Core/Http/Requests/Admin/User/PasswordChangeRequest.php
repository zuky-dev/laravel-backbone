<?php

namespace App\Core\Http\Requests\Admin\User;

use App\Core\Http\Requests\LiveRequest;

class PasswordChangeRequest extends LiveRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(array $data): array
    {
        return [
            'passwordOld' => 'required|string|match_current_password',
            'password' => 'required|string|min:6',
            'passwordConfirm' => 'required_with:password|same:password'
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'passwordOld.required' => __('auth.rules.password.required'),
            'passwordOld.match_current_password' => __('auth.rules.password.match_current_password'),
            'password.required' => __('auth.rules.password.required'),
            'password.min' => __('auth.rules.password.min'),
            'passwordConfirm.required_with' => __('auth.rules.passwordConfirm.required_with'),
            'passwordConfirm.same' => __('auth.rules.passwordConfirm.same'),
        ];
    }
}
