<?php

namespace App\Services\Dashboard;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Support\Carbon;

class DashboardService
{
    /**
     * Compute aggregate metrics for the dashboard.
     */
    public function getStats(User $user): array
    {
        $userProjectIds = Project::where('user_id', $user->id)->pluck('id');

        $totalProjects = $userProjectIds->count();
        $activeProjects = Project::where('user_id', $user->id)
            ->where('status', 'active')
            ->count();

        $tasksQuery = Task::whereIn('project_id', $userProjectIds);

        $totalTasks = (clone $tasksQuery)->count();
        $completedTasks = (clone $tasksQuery)->where('status', 'done')->count();
        $pendingTasks = (clone $tasksQuery)->whereIn('status', ['todo', 'in_progress'])->count();

        $overdueTasks = (clone $tasksQuery)
            ->whereIn('status', ['todo', 'in_progress'])
            ->whereNotNull('due_date')
            ->where('due_date', '<', Carbon::now())
            ->count();

        return [
            'total_projects' => $totalProjects,
            'active_projects' => $activeProjects,
            'total_tasks' => $totalTasks,
            'completed_tasks' => $completedTasks,
            'pending_tasks' => $pendingTasks,
            'overdue_tasks' => $overdueTasks,
        ];
    }
}
