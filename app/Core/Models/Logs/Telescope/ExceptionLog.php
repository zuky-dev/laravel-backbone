<?php

namespace App\Core\Models\Logs\Telescope;

use App\Core\Models\User;
use App\Core\Traits\Model\HasSort;
use App\Core\Traits\Model\HasFilter;
use App\Core\Traits\Model\HasSearch;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ExceptionLog extends AbstractTelescopeEntry
{
    use HasSort;
    use HasSearch;
    use HasFilter;

    protected array $sortable = [
        'thrown-at' => 'createdAt'
    ];

    protected array $filterable = [
        'thrown-at' => 'createdAt',
    ];

    protected array $searchable = [
        'uuid',
        'commit',
        'content->message'
    ];

    protected static function booted()
    {
        static::addGlobalScope('exception_only', function ($builder) {
            $builder->where('type', 'exception');
        });
    }

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);

        $this->with = array_merge($this->with, ['requestLog']);
    }

    public function scopeSearchCommit(Builder $query, ?string $search = null): Builder
    {
        $query->orWhereHas('tags', function ($q) use ($search) {
            $q->whereLike('tag', 'project.git.commit:%' . ($search ?? '') . '%');
        });
        return $query;
    }

    public function message(): Attribute
    {
        return Attribute::make(
            get: fn($value) => $this->content['message']
        );
    }

    public function class(): Attribute
    {
        return Attribute::make(
            get: fn($value) => $this->content['class']
        );
    }

    public function file(): Attribute
    {
        return Attribute::make(
            get: fn($value) => $this->content['file']
        );
    }

    public function line(): Attribute
    {
        return Attribute::make(
            get: fn($value) => $this->content['line']
        );
    }

    public function context(): Attribute
    {
        return Attribute::make(
            get: fn($value) => $this->content['context']
        );
    }

    public function trace(): Attribute
    {
        return Attribute::make(
            get: fn($value) => $this->content['trace']
        );
    }

    public function linePreview(): Attribute
    {
        return Attribute::make(
            get: fn($value) => $this->content['line_preview']
        );
    }

    public function requestLog(): HasOne
    {
        return $this->hasOne(
            RequestLog::class,
            'batch_id',
            'batch_id'
        )->latest();
    }
}
