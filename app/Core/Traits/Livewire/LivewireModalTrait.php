<?php

namespace App\Core\Traits\Livewire;

use App\Core\Livewire\Dashboard\ModalContainer;

trait LivewireModalTrait
{
    public int $index;

    public function mountLivewireModalTrait(): void
    {
        $this->dispatch('show-bs-modal', ['id' => 'modal-container-modal-' . $this->index]);
    }

    public function close(): void
    {
        $this->dispatch('hide-bs-modal', ['id' => 'modal-container-modal-' . $this->index]);
    }
}
