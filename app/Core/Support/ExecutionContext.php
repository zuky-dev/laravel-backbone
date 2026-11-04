<?php

namespace App\Core\Support;

class ExecutionContext
{
    private ?array $context = null;

    public function set(string $type, string $action, array $metadata = []): void
    {
        $this->context = [
            'type' => $type,
            'action' => $action,
            ...$metadata,
        ];
    }

    public function get(): array
    {
        return $this->context ?? [
            'type' => 'unknown',
            'action' => 'unknown',
        ];
    }

    public function clear(): void
    {
        $this->context = null;
    }
}
