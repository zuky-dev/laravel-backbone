<?php

namespace App\Core\Models\Logs;

use App\Core\Traits\Model\HasSort;
use App\Core\Traits\Model\HasFilter;
use App\Core\Traits\Model\HasSearch;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;

class ScheduleLog extends AbstractTelescopeEntry
{
    use HasSort;
    use HasSearch;
    use HasFilter;

    protected array $sortable = [
        'created-at' => 'createdAt'
    ];

    protected array $filterable = [
        'created-at' => 'createdAt',
    ];

    protected array $searchable = [
        'uuid',
        'commit',
        'content->command'
    ];

    protected static function booted()
    {
        static::addGlobalScope('schedule_only', function ($builder) {
            $builder->where('type', 'schedule');
        });
    }

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
    }

    public function scopeSearchCommit(Builder $query, ?string $search = null): Builder
    {
        $query->orWhereHas('tags', function ($q) use ($search) {
            $q->whereLike('tag', 'project.git.commit:%' . ($search ?? '') . '%');
        });
        return $query;
    }

    public function command(): Attribute
    {
        return Attribute::make(
            get: fn($value) => $this->content['command']
        );
    }

    public function expression(): Attribute
    {
        return Attribute::make(
            get: fn($value) => $this->content['expression']
        );
    }

    public function output(): Attribute
    {
        return Attribute::make(
            get: fn($value) => $this->content['output']
        );
    }
}
