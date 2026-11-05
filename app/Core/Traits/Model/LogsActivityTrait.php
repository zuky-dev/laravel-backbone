<?php

namespace App\Core\Traits\Model;

use App\Core\Constants\Admin\Logs\ActivityLogConstants;
use App\Core\Models\BaseModel;
use App\Core\Models\Logs\AbstractTelescopeEntry;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

/**
 * @mixin BaseModel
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
