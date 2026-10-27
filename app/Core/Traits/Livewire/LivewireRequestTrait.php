<?php

namespace App\Core\Traits\Livewire;

use Livewire\Drawer\Utils;
use App\Core\Http\Requests\LiveRequest;
use Illuminate\Support\Facades\Validator;

trait LivewireRequestTrait
{
    protected function validateViaRequest(string $requestClass, array $only = []): array
    {
        $data = Utils::getPublicPropertiesDefinedOnSubclass($this);

        return $this->validateDataViaRequest($data, $requestClass, $only);
    }

    protected function validateDataViaRequest(array $data, string $requestClass, array $only = []): array
    {
        return $this->validateDataRequest($data, $requestClass, $only);
    }

    private function validateDataRequest(array $data, string $requestClass, array $only = []): array
    {
        /**
         * @var LiveRequest $request
         */
        $request = new $requestClass();
        $rules = $request->rules($data);


        if (!empty($only)) {
            $rulesNew = [];

            foreach ($only as $value) {
                $rulesNew[$value] = $rules[$value];
            }

            $rules = $rulesNew;
        }

        return Validator::validate($data, $rules, $request->messages());
    }
}
