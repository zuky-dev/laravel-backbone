<?php

namespace App\Core\Models\Logs;

use App\Core\Constants\Database\DbConstants;
use App\Core\Constants\Model\SortConstants;
use App\Core\Traits\Model\HasFilter;
use App\Core\Traits\Model\HasSort;
use App\Core\Traits\ModelTrait;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Spatie\Activitylog\Models\Activity as BaseActivity;

class Activity extends BaseActivity
{
    use ModelTrait;
    use HasSort;
    use HasFilter;

    protected $connection = DbConstants::CONNECTION_LOGS;
    protected string $defaultSortDirection = SortConstants::TYPE_DESC;

    protected array $sortable = [
        'created-at' => 'createdAt'
    ];

    protected array $filterable = [
        'created-at' => 'createdAt',
        'log-name' => 'logName',
        'event' => 'event',
        'causer-id' => 'causerId',
        'subject-type' => 'subjectType',
        'subject-id' => 'subjectId'
    ];

    public function projectGit(): Attribute
    {
        return Attribute::make(
            get: function () {
                $git = $this->properties['git'] ?? null;

                if (is_null($git)) {
                    return null;
                }

                return (object)$git;
            },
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

    /**
     * @return MorphTo<Model, $this>
     */
    public function causer(): MorphTo
    {
        return $this->morphTo()->withTrashed();
    }
}
