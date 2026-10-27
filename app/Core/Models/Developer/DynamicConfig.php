<?php

namespace App\Core\Models\Developer;

use App\Core\Models\AbstractModel;
use App\Core\Traits\Model\HasSearch;
use App\Core\Constants\Database\DbConstants;
use App\Core\Traits\Model\DynamicConfigTrait;
use Illuminate\Database\Eloquent\Casts\Attribute;

class DynamicConfig extends AbstractModel
{
    use DynamicConfigTrait;
    use HasSearch;

    public const TYPE_BOOLEAN = 'BOOLEAN';
    public const TYPE_INTEGER = 'INTEGER';
    public const TYPE_FLOAT = 'FLOAT';
    public const TYPE_STRING = 'STRING';
    public const TYPE_DATETIME = 'DATETIME';
    public const TYPE_ENUM = 'ENUM';
    public const TYPE_JSON = 'JSON';

    public const TYPES = [
        self::TYPE_BOOLEAN,
        self::TYPE_INTEGER,
        self::TYPE_FLOAT,
        self::TYPE_STRING,
        self::TYPE_DATETIME,
        self::TYPE_ENUM,
        self::TYPE_JSON,
    ];

    protected $connection = DbConstants::CONNECTION_MAIN;

    protected $keyType = 'string';
    protected $primaryKey = 'name';
    protected $guarded = [];

    protected $fillable = [
        'name',
        'label',
        'type',
        'enums',
        'value',
        'default_value',
    ];

    protected array $searchable = [
        'name',
        'label',
        'value',
        'default_value',
    ];

    public $timestamps = false;

    public function enums(): Attribute
    {
        return Attribute::make(
            get: fn($value) => json_decode($this->attributes['enums']),
            set: fn($value) => $this->attributes['enums'] = $value ? json_encode($value) : null
        );
    }
    public function value(): Attribute
    {
        return Attribute::make(
            get: function ($value) {
                $value ??= $this->attributes['default_value'];

                return $this->resolveValue($this->attributes['type'], $value);
            },
        );
    }

    public function strigifiedValue(): Attribute
    {
        return Attribute::make(
            get: function ($value) {
                $default = $this->attributes['value'] ?? $this->attributes['default_value'];

                if (is_null($default)) {
                    return null;
                }

                if ($this->attributes['type'] === self::TYPE_JSON) {
                    return json_encode(json_decode($this->attributes['value'] ?? $this->attributes['default_value']), JSON_PRETTY_PRINT);
                }
                return $this->attributes['value'] ?? $this->attributes['default_value'];
            },
            set: function ($value) {
                $this->attributes['value'] = $value;
            }
        );
    }

    public function defaultValue(): Attribute
    {
        return Attribute::make(
            get: fn($value) => $this->resolveValue($this->attributes['type'], $value),
        );
    }
}
