<?php

namespace App\Core\Http\Requests\Auth;

use App\Core\Http\Requests\LiveRequest;

class RegisterRequest extends LiveRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(array $data): array
    {
        return [
            'account' => 'required|string|unique:users,account',
            'email' => 'required|string|email|unique:users,email',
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
            'account.required' => __('auth.rules.account.required'),
            'account.unique' => __('auth.rules.account.unique'),
            'email.required' => __('auth.rules.email.required'),
            'email.email' => __('auth.rules.email.email'),
            'email.unique' => __('auth.rules.email.unique'),
            'password.required' => __('auth.rules.password.required'),
            'password.min' => __('auth.rules.password.min'),
            'passwordConfirm.required_with' => __('auth.rules.passwordConfirm.required_with'),
            'passwordConfirm.same' => __('auth.rules.passwordConfirm.same'),
        ];
    }
}
