<?php

namespace App\Core\Http\Requests\Auth;

use App\Core\Http\Requests\LiveRequest;

class LoginRequest extends LiveRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(array $data): array
    {
        return [
            'email' => 'required|string|email',
            'password' => 'required|string|min:6',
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
            'email.required' => __('auth.rules.email.required'),
            'email.email' => __('auth.rules.email.email'),
            'password.required' => __('auth.rules.password.required'),
            'password.min' => __('auth.rules.password.min'),
        ];
    }
}
