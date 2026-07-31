<?php

namespace App\Services\Notifications;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class NotificationService
{
    /**
     * List user notifications (unread first or all).
     */
    public function list(User $user, bool $unreadOnly = false, int $perPage = 15): LengthAwarePaginator
    {
        $query = $unreadOnly ? $user->unreadNotifications() : $user->notifications();
        return $query->latest()->paginate($perPage);
    }

    /**
     * Mark a specific notification as read.
     */
    public function markAsRead(User $user, string $id): bool
    {
        $notification = $user->notifications()->where('id', $id)->firstOrFail();
        $notification->markAsRead();
        return true;
    }

    /**
     * Mark all notifications as read.
     */
    public function markAllAsRead(User $user): int
    {
        $unreadCount = $user->unreadNotifications()->count();
        $user->unreadNotifications->markAsRead();
        return $unreadCount;
    }
}
