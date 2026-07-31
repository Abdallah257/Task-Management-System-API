<?php

namespace App\Http\Controllers\Api\V1\Tasks;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Tasks\UpdateTaskRequest;
use App\Http\Resources\Api\V1\Tasks\TaskResource;
use App\Models\Task;
use App\Services\Tasks\TaskService;
use App\Traits\ApiResponse;

class UpdateTaskController extends Controller
{
    use ApiResponse;

    public function __invoke(UpdateTaskRequest $request, Task $task, TaskService $taskService)
    {
        $task = $taskService->update($request->user(), $task, $request->validated());

        return $this->success(new TaskResource($task), 'Task updated successfully.');
    }
}
