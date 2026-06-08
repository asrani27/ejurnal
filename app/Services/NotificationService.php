<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class NotificationService
{
    public function notify(int $userId, string $title, string $message, ?string $url = null): Notification
    {
        return Notification::create([
            'user_id' => $userId,
            'title' => $title,
            'message' => $message,
            'url' => $url,
        ]);
    }

    public function notifyAdmins(string $title, string $message, ?string $url = null): void
    {
        $admins = User::where('role', 'Admin')->where('is_active', true)->get();

        DB::transaction(function () use ($admins, $title, $message, $url) {
            foreach ($admins as $admin) {
                $this->notify($admin->id, $title, $message, $url);
            }
        });
    }

    public function notifyRole(string $role, string $title, string $message, ?string $url = null): void
    {
        $users = User::where('role', $role)->where('is_active', true)->get();

        DB::transaction(function () use ($users, $title, $message, $url) {
            foreach ($users as $user) {
                $this->notify($user->id, $title, $message, $url);
            }
        });
    }

    public function markAsRead(int $notificationId): void
    {
        Notification::where('id', $notificationId)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
    }

    public function markAllAsRead(int $userId): void
    {
        Notification::where('user_id', $userId)
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
    }

    public function getUnreadCount(int $userId): int
    {
        return Notification::where('user_id', $userId)
            ->where('is_read', false)
            ->count();
    }
}
