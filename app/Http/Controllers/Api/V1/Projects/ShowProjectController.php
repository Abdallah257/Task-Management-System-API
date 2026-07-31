<?php

namespace App\Http\Controllers\Api\V1\Projects;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\Projects\ProjectResource;
use App\Models\Project;
use App\Services\Projects\ProjectService;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class ShowProjectController extends Controller
{
    use ApiResponse;

    public function __invoke(Request $request, Project $project, ProjectService $projectService)
    {
        $project = $projectService->show($request->user(), $project);

        return $this->success(new ProjectResource($project), 'Project details retrieved successfully.');
    }
}
