<?php

namespace App\Core\Traits;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @mixin Model
 * @mixin SoftDeletes
 */
trait ModelTrait
{
    use HasFactory;

    /**
     * Get an attribute from the model.
     */
    public function getAttribute($key)
    {
        if (array_key_exists($key, $this->relations)) {
            $value = parent::getAttribute($key);
        } else {
            $value = parent::getAttribute(Str::snake($key));
        }

        return $value;
    }

    /**
     * Set a given attribute on the model.
     */
    public function setAttribute($key, $value)
    {
        return parent::setAttribute(Str::snake($key), $value);
    }

    public function getById(int $id): Model
    {
        $query = $this->query();
        $this->appendTrashed($query);

        return $query->findOrFail($id);
    }

    public function getByColumn(string $column, mixed $value): Model
    {
        $query = $this->query();
        $this->appendTrashed($query);

        return $query->where($column, $value)->firstOrFail();
    }

    public function fill(array $attributes): self
    {
        $data = [];

        foreach ($attributes as $name => $value) {
            $data[Str::snake($name)] = $value;
        }

        return parent::fill($data);
    }

    /**
     * @return array{previous:?Model,next:?Model}
     */
    public function getModelSwitch(): array
    {
        return [
            'previous' => $this->getPrevious(),
            'next' => $this->getNext()
        ];
    }

    public function getPrevious(): ?Model
    {
        return $this->where('id', '<', $this->getAttribute('id'))->orderBy('id', 'desc')->first();
    }

    public function getNext(): ?Model
    {
        return $this->where('id', '>', $this->getAttribute('id'))->orderBy('id', 'asc')->first();
    }

    public function toArray(): array
    {
        return array_merge(
            ['class' => $this::class],
            parent::toArray()
        );
    }

    protected function appendTrashed(Builder &$query): void
    {
        if (in_array(SoftDeletes::class, class_uses_recursive($this))) {
            $query = $query->withTrashed();
        }
    }
}
