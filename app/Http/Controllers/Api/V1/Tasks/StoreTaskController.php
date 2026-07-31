<?php

namespace App\Http\Controllers\Api\V1\Tasks;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Tasks\StoreTaskRequest;
use App\Http\Resources\Api\V1\Tasks\TaskResource;
use App\Services\Tasks\TaskService;
use App\Traits\ApiResponse;

class StoreTaskController extends Controller
{
    use ApiResponse;

    public function __invoke(StoreTaskRequest $request, TaskService $taskService)
    {
        $task = $taskService->store($request->user(), $request->validated());

        return $this->success(new TaskResource($task), 'Task created successfully.', 201);
    }
}
