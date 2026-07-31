<?php

namespace App\Http\Controllers\Api\V1\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\Dashboard\DashboardResource;
use App\Services\Dashboard\DashboardService;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class GetDashboardStatsController extends Controller
{
    use ApiResponse;

    public function __invoke(Request $request, DashboardService $dashboardService)
    {
        $stats = $dashboardService->getStats($request->user());

        return $this->success(new DashboardResource($stats), 'Dashboard stats retrieved successfully.');
    }
}
