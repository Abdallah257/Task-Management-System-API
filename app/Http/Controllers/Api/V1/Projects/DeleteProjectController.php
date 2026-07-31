<?php

namespace App\Http\Controllers\Api\V1\Projects;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Services\Projects\ProjectService;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class DeleteProjectController extends Controller
{
    use ApiResponse;

    public function __invoke(Request $request, Project $project, ProjectService $projectService)
    {
        $projectService->delete($request->user(), $project);

        return $this->success(null, 'Project soft-deleted successfully.');
    }
}
