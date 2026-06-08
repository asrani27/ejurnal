<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ActivityLogService
{
    public function log(string $module, string $activity, ?string $description = null): ActivityLog
    {
        $request = app(Request::class);

        return ActivityLog::create([
            'user_id' => Auth::id(),
            'module' => $module,
            'activity' => $activity,
            'description' => $description,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'created_at' => now(),
        ]);
    }

    public function logCreate(string $module, $model, ?string $description = null): ActivityLog
    {
        return $this->log(
            $module,
            'create',
            $description ?? "Created new {$module}: " . ($model->name ?? $model->id ?? 'N/A')
        );
    }

    public function logUpdate(string $module, $model, ?string $description = null): ActivityLog
    {
        return $this->log(
            $module,
            'update',
            $description ?? "Updated {$module}: " . ($model->name ?? $model->id ?? 'N/A')
        );
    }

    public function logDelete(string $module, $model, ?string $description = null): ActivityLog
    {
        return $this->log(
            $module,
            'delete',
            $description ?? "Deleted {$module}: " . ($model->name ?? $model->id ?? 'N/A')
        );
    }

    public function logLogin(string $module = 'auth'): ActivityLog
    {
        return $this->log($module, 'login', 'User logged in');
    }

    public function logLogout(string $module = 'auth'): ActivityLog
    {
        return $this->log($module, 'logout', 'User logged out');
    }
}
