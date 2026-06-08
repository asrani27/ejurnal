<?php

namespace App\Observers;

use App\Models\ActivityLog;
use App\Services\ActivityLogService;
use Illuminate\Support\Facades\Auth;

class ActivityLogObserver
{
    protected $activityLogService;

    public function __construct(ActivityLogService $activityLogService)
    {
        $this->activityLogService = $activityLogService;
    }

    public function created($model)
    {
        $module = $this->getModuleName($model);
 $this->activityLogService->logCreate($module, $model);
    }

    public function updated($model)
    {
        $module = $this->getModuleName($model);
        $this->activityLogService->logUpdate($module, $model);
    }

    public function deleted($model)
    {
        $module = $this->getModuleName($model);
        $this->activityLogService->logDelete($module, $model);
    }

    protected function getModuleName($model): string
    {
        $className = class_basename($model);
        return strtolower(preg_replace('/(?<!^)[A-Z]/', '_$0', $className));
    }
}
