<?php

namespace App\Core\Http\Requests\Admin\User;

use App\Core\Http\Requests\LiveRequest;

class ProfileSessionsLogoutRequest extends LiveRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(array $data = []): array
    {
        return [
            'password' => 'required|string|match_current_password',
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
            'password.required' => __('auth.rules.password.required'),
            'password.match_current_password' => __('auth.rules.password.match_current_password'),
        ];
    }
}
