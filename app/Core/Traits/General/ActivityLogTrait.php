<?php

namespace App\Core\Traits\General;

use Illuminate\Support\Facades\Auth;

trait ActivityLogTrait
{
    protected function logActivity(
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
