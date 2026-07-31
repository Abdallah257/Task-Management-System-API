<?php

namespace App\Http\Resources\Api\V1\Dashboard;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DashboardResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'total_projects' => $this->resource['total_projects'] ?? 0,
            'active_projects' => $this->resource['active_projects'] ?? 0,
            'total_tasks' => $this->resource['total_tasks'] ?? 0,
            'completed_tasks' => $this->resource['completed_tasks'] ?? 0,
            'pending_tasks' => $this->resource['pending_tasks'] ?? 0,
            'overdue_tasks' => $this->resource['overdue_tasks'] ?? 0,
        ];
    }
}
