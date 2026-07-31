<?php

namespace App\Http\Controllers\Api\V1\Projects;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\Projects\ProjectCollection;
use App\Services\Projects\ProjectService;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class ListProjectsController extends Controller
{
    use ApiResponse;

    public function __invoke(Request $request, ProjectService $projectService)
    {
        $perPage = (int) $request->get('per_page', 15);
        $projects = $projectService->list($request->user(), $perPage);

        return $this->success(new ProjectCollection($projects), 'Projects retrieved successfully.');
    }
}
