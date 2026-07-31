<?php

namespace App\Http\Controllers\Api\V1\Notifications;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\Notifications\NotificationResource;
use App\Services\Notifications\NotificationService;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class ListNotificationsController extends Controller
{
    use ApiResponse;

    public function __invoke(Request $request, NotificationService $notificationService)
    {
        $unreadOnly = $request->boolean('unread', false);
        $perPage = (int) $request->get('per_page', 15);

        $notifications = $notificationService->list($request->user(), $unreadOnly, $perPage);

        return $this->success(
            NotificationResource::collection($notifications),
            'Notifications retrieved successfully.'
        );
    }
}
