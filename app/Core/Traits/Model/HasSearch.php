<?php

namespace App\Core\Traits\Model;

use Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

/**
 * @mixin Model
 * @property string[]|null $sortable
 */
trait HasSearch
{
    public function initializeHasSearch(): void
    {
        if (!isset($this->searchable) && method_exists($this, 'searchable')) {
            $this->searchable = $this->searchable();
        }
    }

    public function scopeSearch(Builder $query, ?string $search = null): Builder
    {
        if (is_null($search)) {
            return $query;
        }

        $query->where(function (Builder $q) use ($search) {
            $first = true;
            foreach ($this->searchable as $searchable) {
                $scopeSearchMethod = 'scopeSearch' . ucfirst(Str::camel($searchable));
                $seachMethod = 'search' . ucfirst(Str::camel($searchable));

                if (method_exists($this, $scopeSearchMethod)) {
                    $q->{$seachMethod}($search);
                    $first = false;
                } else {
                    if ($first) {
                        $q->where(Str::snake($searchable), 'LIKE', "%$search%");
                    } else {
                        $q->orWhere(Str::snake($searchable), 'LIKE', "%$search%");
                    }

                    $first = false;
                }
            }
        });

        return $query;
    }
}
