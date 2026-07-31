<?php

namespace App\Http\Controllers\Api\V1\Tasks;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\Tasks\TaskResource;
use App\Models\Task;
use App\Services\Tasks\TaskService;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class ShowTaskController extends Controller
{
    use ApiResponse;

    public function __invoke(Request $request, Task $task, TaskService $taskService)
    {
        $task = $taskService->show($request->user(), $task);

        return $this->success(new TaskResource($task), 'Task details retrieved successfully.');
    }
}
