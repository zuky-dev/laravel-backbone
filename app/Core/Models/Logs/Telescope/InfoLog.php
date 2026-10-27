<?php

namespace App\Core\Models\Logs\Telescope;

use App\Core\Traits\Model\HasSort;
use App\Core\Traits\Model\HasFilter;
use App\Core\Traits\Model\HasSearch;
use App\Core\Constants\Model\SortConstants;
use App\Core\Constants\Model\FilterConstants;
use Illuminate\Database\Eloquent\Builder;
use App\Core\Constants\Admin\Logs\LogConstants;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\HasOne;

class InfoLog extends AbstractTelescopeEntry
{
    use HasSort;
    use HasSearch;
    use HasFilter;

    protected array $sortable = [
        'created-at' => 'createdAt',
        'severity'
    ];

    protected array $filterable = [
        'created-at' => 'createdAt',
        'severity' => 'severity'
    ];

    protected array $searchable = [
        'uuid',
    ];

    protected static function booted()
    {
        static::addGlobalScope('log_only', function ($builder) {
            $builder->where('type', 'log');
        });
    }

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);

        $this->with = array_merge($this->with, ['requestLog']);
    }

    public function scopeOrderSeverity(Builder $query, ?string $direction = SortConstants::TYPE_ASC): Builder
    {
        $case = 'CASE';

        foreach (LogConstants::MAPPING as $level => $data) {
            $severity = $data['severity'];
            $case .= " WHEN JSON_UNQUOTE(JSON_EXTRACT(content, '$.level')) = '{$level}' THEN {$severity}";
        }

        $case .= ' ELSE 0 END';

        $query->orderByRaw($case . ' ' . $direction);

        return $query;
    }

    public function scopeFilterSeverity(Builder $query, string $clause, string|array|null $value): Builder
    {
        if (is_null($value)) {
            return $query;
        }

        if (is_string($value)) {
            $value = [$value];
        }

        $query->whereIn('content->level', $value);

        return $query;
    }

    public function level(): Attribute
    {
        return Attribute::make(
            get: fn($value) => $this->content['level']
        );
    }

    public function message(): Attribute
    {
        return Attribute::make(
            get: fn($value) => $this->content['message']
        );
    }

    public function context(): Attribute
    {
        return Attribute::make(
            get: fn($value) => $this->content['context']
        );
    }

    public function severity(): Attribute
    {
        return Attribute::make(
            get: fn($value) => LogConstants::MAPPING[$this->content['level']]['severity']
        );
    }

    public function colorClass(): Attribute
    {
        return Attribute::make(
            get: fn($value) => LogConstants::MAPPING[$this->content['level']]['colorClass']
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
