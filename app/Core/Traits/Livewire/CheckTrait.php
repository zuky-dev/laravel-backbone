<?php

namespace App\Core\Traits\Livewire;

use App\Core\Livewire\Component;

/**
 * @mixin Component
 */
trait CheckTrait
{
    private $traits = [];

    public function bootCheckTrait(): void
    {
        $this->traits = class_uses_recursive($this::class);
    }

    protected function checkTrait(string $trait): bool
    {
        return in_array($trait, $this->traits);
    }
}
