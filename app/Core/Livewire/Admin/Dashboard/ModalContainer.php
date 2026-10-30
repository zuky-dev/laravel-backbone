<?php

namespace App\Core\Livewire\Admin\Dashboard;

use Illuminate\View\View;
use App\Core\Livewire\Component;

class ModalContainer extends Component
{
    public array $modals = [];

    protected $listeners = ['openModal', 'closeModal', 'modalHidden'];

    public function openModal(string $component, array $params = []): void
    {
        $index = count($this->modals);

        $this->modals[] = [
            'index' => $index,
            'component' => $component,
            'params' => $params,
        ];
    }

    public function closeModal($index): void
    {
        unset($this->modals[$index]);
    }

    public function render(): View
    {
        return view('livewire.core.admin.dashboard.modal-container');
    }

    public function modalHidden(string $modalId)
    {
        $index = collect($this->modals)->search(fn($modal) => 'modal-container-modal-' . $modal['index'] === $modalId);

        if ($index !== false) {
            $this->closeModal($index);
        }
    }
}
