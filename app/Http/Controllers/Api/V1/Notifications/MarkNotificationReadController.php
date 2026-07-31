<?php

namespace App\Http\Controllers\Api\V1\Notifications;

use App\Http\Controllers\Controller;
use App\Services\Notifications\NotificationService;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class MarkNotificationReadController extends Controller
{
    use ApiResponse;

    public function __invoke(Request $request, ?string $id = null, NotificationService $notificationService)
    {
        if ($id && $id !== 'all') {
            $notificationService->markAsRead($request->user(), $id);
            return $this->success(null, 'Notification marked as read.');
        }

        $count = $notificationService->markAllAsRead($request->user());
        return $this->success(['updated_count' => $count], 'All notifications marked as read.');
    }
}
