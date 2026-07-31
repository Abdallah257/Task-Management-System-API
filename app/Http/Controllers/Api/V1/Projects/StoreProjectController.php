<?php

namespace App\Http\Controllers\Api\V1\Projects;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Projects\StoreProjectRequest;
use App\Http\Resources\Api\V1\Projects\ProjectResource;
use App\Services\Projects\ProjectService;
use App\Traits\ApiResponse;

class StoreProjectController extends Controller
{
    use ApiResponse;

    public function __invoke(StoreProjectRequest $request, ProjectService $projectService)
    {
        $project = $projectService->store($request->user(), $request->validated());

        return $this->success(new ProjectResource($project), 'Project created successfully.', 201);
    }
}
