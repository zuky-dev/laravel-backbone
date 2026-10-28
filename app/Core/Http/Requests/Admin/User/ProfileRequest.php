<?php

namespace App\Core\Http\Requests\Admin\User;

use Auth;
use App\Core\Models\User;
use Illuminate\Validation\Rule;
use App\Core\Http\Requests\LiveRequest;

class ProfileRequest extends LiveRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(array $data = []): array
    {
        $data = (object) $data;

        return [
            'titleBefore' => 'nullable|string',
            'titleAfter' => 'nullable|string',
            'firstName' => 'nullable|string',
            'lastName' => 'nullable|string',
            'email' => 'nullable|string|email',
            'password' => [
                Rule::requiredIf(function () use ($data) {
                    /**
                     * @var User $user
                     */
                    $user = Auth::user();

                    return $data->email && $user->email != $data->email;
                }),
                'nullable',
                'string',
                'match_current_password'
            ],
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
            'email.email' => __('auth.rules.email.email'),
            'password.required_if' => __('auth.rules.password.required'),
            'password.match_current_password' => __('auth.rules.password.match_current_password'),
        ];
    }
}
