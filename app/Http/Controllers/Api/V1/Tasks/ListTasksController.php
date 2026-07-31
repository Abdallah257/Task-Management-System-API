<?php

namespace App\Http\Controllers\Api\V1\Tasks;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\Tasks\TaskCollection;
use App\Services\Tasks\TaskService;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class ListTasksController extends Controller
{
    use ApiResponse;

    public function __invoke(Request $request, TaskService $taskService)
    {
        $filters = $request->only(['project_id', 'status', 'priority', 'search', 'title']);
        $perPage = (int) $request->get('per_page', 15);

        $tasks = $taskService->list($request->user(), $filters, $perPage);

        return $this->success(new TaskCollection($tasks), 'Tasks retrieved successfully.');
    }
}
