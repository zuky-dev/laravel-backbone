<?php

namespace App\Core\Http\Requests\Admin\User;

use App\Core\Http\Requests\LiveRequest;

class PasswordVerificationRequest extends LiveRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(array $data): array
    {
        return [
            'password' => ['required', 'string']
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
            'password.required' => __('auth.rules.password.required')
        ];
    }
}
