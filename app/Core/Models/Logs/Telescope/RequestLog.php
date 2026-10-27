<?php

namespace App\Core\Models\Logs\Telescope;

use App\Core\Traits\Model\HasSort;
use App\Core\Traits\Model\HasFilter;
use App\Core\Traits\Model\HasSearch;
use Illuminate\Database\Eloquent\Casts\Attribute;

class RequestLog extends AbstractTelescopeEntry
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
    ];

    protected static function booted()
    {
        static::addGlobalScope('request_only', function ($builder) {
            $builder->where('type', 'request');
        });
    }

    public function method(): Attribute
    {
        return Attribute::make(
            get: fn($value) => $this->content['method']
        );
    }

    public function uri(): Attribute
    {
        return Attribute::make(
            get: fn($value) => $this->content['uri']
        );
    }

    public function payload(): Attribute
    {
        return Attribute::make(
            get: fn($value) => $this->content['payload']
        );
    }

    public function ipAddress(): Attribute
    {
        return Attribute::make(
            get: fn($value) => $this->content['ip_address']
        );
    }

    public function responseStatus(): Attribute
    {
        return Attribute::make(
            get: fn($value) => $this->content['response_status']
        );
    }
}
