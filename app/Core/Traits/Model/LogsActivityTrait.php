<?php

namespace App\Core\Traits\Model;

use App\Core\Constants\Admin\Logs\ActivityLogConstants;
use App\Core\Models\BaseModel;
use App\Core\Models\Logs\AbstractTelescopeEntry;
use App\Core\Models\Logs\Activity;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

/**
 * @mixin BaseModel
 * @mixin SoftDeletes
 */
trait LogsActivityTrait
{
    use LogsActivity;

    public function bootLogsActivityTrait(): void
    {
        if ($this instanceof AbstractTelescopeEntry) {
            $this->disableLogging();
        }
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly($this->activityLogOnly())
            ->logOnlyDirty()
            ->dontLogEmptyChanges()
            ->useLogName($this->getLogName())
            ->setDescriptionForEvent(fn(string $eventName) => $eventName);
    }

    protected function getLogName(): string
    {
        return ActivityLogConstants::DEFAULT_LOG_NAME;
    }

    public function beforeActivityLogged(Activity $activity, string $eventName): void
    {
        if ($eventName !== 'deleted') {
            return;
        }

        $event = 'force-deleted';

        if (is_a($this, SoftDeletes::class)) {
            $event = $this->isForceDeleting()
                ? 'force-deleted'
                : 'deleted';

            return;
        }

        $activity->event = $event;
        $activity->description = $event;
    }

    protected function activityLogExcept(): array
    {
        return [];
    }

    protected function activityLogOnly(): array
    {
        return array_diff(
            array_keys($this->getAttributes()),
            ActivityLogConstants::DEFAULT_UNTRACKED_COLUMNS,
            $this->activityLogExcept()
        );
    }
}
