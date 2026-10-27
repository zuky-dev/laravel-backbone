<?php

namespace App\Core\Traits\Livewire;

use Throwable;
use Illuminate\View\View;
use App\Core\Livewire\Admin\Component;
use App\Core\Constants\Dashboard\NotificationConstants;

/**
 * @mixin Component
 */
trait LivewireDashboardTrait
{
    protected function addFlash(string $name, string $message): void
    {
        session()->flash($name, $message);
    }

    protected function addNotification(string $type, string|View $message, array $options = []): void
    {
        if (in_array($type, NotificationConstants::TYPES)) {
            $message = is_string($message) ? $message : $message->render();

            $this->dispatch('create-notification', [
                'type' => $type,
                'message' => $message,
                'options' => $options,
            ]);
        }
    }

    protected function openModal(string $modalPath, array $properties): void
    {
        $this->dispatch('openModal', $modalPath, $properties);
    }
}
