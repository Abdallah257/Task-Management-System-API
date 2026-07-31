<?php

namespace App\Http\Controllers\Api\V1\Tasks;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Services\Tasks\TaskService;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class DeleteTaskController extends Controller
{
    use ApiResponse;

    public function __invoke(Request $request, Task $task, TaskService $taskService)
    {
        $taskService->delete($request->user(), $task);

        return $this->success(null, 'Task soft-deleted successfully.');
    }
}
