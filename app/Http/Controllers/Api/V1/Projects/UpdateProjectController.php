<?php

namespace App\Http\Controllers\Api\V1\Projects;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Projects\UpdateProjectRequest;
use App\Http\Resources\Api\V1\Projects\ProjectResource;
use App\Models\Project;
use App\Services\Projects\ProjectService;
use App\Traits\ApiResponse;

class UpdateProjectController extends Controller
{
    use ApiResponse;

    public function __invoke(UpdateProjectRequest $request, Project $project, ProjectService $projectService)
    {
        $project = $projectService->update($request->user(), $project, $request->validated());

        return $this->success(new ProjectResource($project), 'Project updated successfully.');
    }
}
