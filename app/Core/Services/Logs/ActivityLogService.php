<?php

namespace App\Core\Services\Logs;

use App\Core\Models\Logs\Activity;
use App\Core\Services\BaseService;
use Illuminate\Support\Facades\Auth;

class ActivityLogService extends BaseService
{
    public function __construct(
        Activity $model
    ) {
        parent::__construct($model);
    }

    public static function log(
        string $logName,
        string $event,
        $model = null,
        ?string $description = null,
        ?array $properties = []
    ): void {
        $user = Auth::user();

        $activity = activity($logName)
            ->causedBy($user)
            ->event($event)
            ->withProperties($properties);

        if (!is_null($model)) {
            $activity = $activity->performedOn($model);
        }

        $activity->log($description ?? $event);
    }
}
