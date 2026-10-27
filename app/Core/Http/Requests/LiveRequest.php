<?php

namespace App\Core\Http\Requests;

abstract class LiveRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    abstract public function rules(array $data): array;

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    abstract public function messages(): array;
}
