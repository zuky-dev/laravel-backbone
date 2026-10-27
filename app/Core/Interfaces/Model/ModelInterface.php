<?php

namespace App\Core\Interfaces\Model;

use Illuminate\Database\Eloquent\Model;

interface ModelInterface
{
    public function getById(int $id): Model;

    public function getByColumn(string $column, mixed $value): Model;

    /**
     * @return array{previous:?Model,next:?Model}
     */
    public function getModelSwitch(): array;

    public function getPrevious(): ?Model;

    public function getNext(): ?Model;
}
