<?php

namespace App\Core\Models\Logs\Telescope;

use Arr;
use App\Core\Traits\ModelTrait;
use App\Core\Models\Logs\BaseModel;
use App\Core\Constants\Model\SortConstants;
use Illuminate\Database\Eloquent\Builder;
use Laravel\Telescope\Storage\EntryModel;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\HasMany;

abstract class AbstractTelescopeEntry extends BaseModel
{
    use ModelTrait;

    protected $table = 'telescope_entries';

    protected $primaryKey = 'uuid';
    protected $keyType = 'string';

    protected $fillable = [
        'sequence',
        'uuid',
        'batch_id',
        'family_hash',
        'type',
        'content'
    ];

    protected $casts = [
        'content' => 'array',
    ];

    protected $with = [
        'tags',
    ];

    protected $dateFormat = 'd.m.Y H:i';

    protected string $defaultSortDirection = SortConstants::TYPE_DESC;
    protected string $defaultSortColumn = 'created_at';

    protected ?object $tagsConfigObject = null;

    public function scopeSearchUuid(Builder $query, ?string $search = null): Builder
    {
        $query->orWhereHas('tags', function ($q) use ($search) {
            $q->whereLike('tag', 'reference:%' . ($search ?? '') . '%');
        });
        return $query;
    }

    public function tagsConfig(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->tagsConfigObject ?? $this->resolveTags(),
        );
    }

    public function reference(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->tagsConfig?->reference ?? $this->uuid,
        );
    }

    public function projectEnviroment(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->tagsConfig?->project?->enviroment,
        );
    }

    public function projectGit(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->tagsConfig?->project?->git,
        );
    }

    public function projectGitString(): Attribute
    {
        return Attribute::make(
            get: function () {
                $git = $this->projectGit;

                if (!$git) {
                    return null;
                }

                return $git->branch . '@' . $git->commit;
            },
        );
    }

    public function projectSetup(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->tagsConfig?->project?->setup,
        );
    }

    public function auth(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->tagsConfig?->auth ?? null,
        );
    }

    public function authString(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->auth?->isLogged ?
                $this->auth->userClass . ':' . $this->auth->user->id :
                null,
        );
    }

    public function batchEntries(): HasMany
    {
        return $this->hasMany(
            EntryModel::class,
            'batch_id',
            'batch_id'
        );
    }

    public function tags(): HasMany
    {
        return $this->hasMany(
            Tag::class,
            'entry_uuid',
            'uuid'
        );
    }

    protected function resolveTags(): ?object
    {
        $resolvedTags = [];

        foreach ($this->tags as $tag) {
            $parts = explode(':', $tag->tag, 2);

            if (count($parts) === 2) {
                $keys = explode('.', $parts[0]);
                $value = $this->parseValue($parts[1]);

                $this->setNestedValue($resolvedTags, $keys, $value);
            }
        }

        $this->tagsConfigObject = json_decode(json_encode($resolvedTags), false);

        return $this->tagsConfigObject;
    }

    protected function parseValue($value)
    {
        if (is_numeric($value)) {
            return strpos($value, '.') === false ? (int) $value : (float) $value;
        }

        if (strtolower($value) === 'true') {
            return true;
        }

        if (strtolower($value) === 'false') {
            return false;
        }

        return $value;
    }

    protected function setNestedValue(&$array, $keys, $value)
    {
        $currentKey = array_shift($keys);

        if (empty($keys)) {
            $array[$currentKey] = $value;
        } else {
            if (!isset($array[$currentKey])) {
                $array[$currentKey] = [];
            }

            $this->setNestedValue($array[$currentKey], $keys, $value);
        }
    }
}
