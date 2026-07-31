<?php

namespace App\Services\Tasks;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class TaskService
{
    /**
     * List tasks (for a specific project or all user projects) with filters & search.
     */
    public function list(User $user, array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = Task::whereHas('project', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        });

        // Filter by project_id if provided
        if (!empty($filters['project_id'])) {
            $query->where('project_id', $filters['project_id']);
        }

        // Filter by status
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        // Filter by priority
        if (!empty($filters['priority'])) {
            $query->where('priority', $filters['priority']);
        }

        // Search by title
        if (!empty($filters['search']) || !empty($filters['title'])) {
            $searchTerm = $filters['search'] ?? $filters['title'];
            $query->where('title', 'like', '%' . $searchTerm . '%');
        }

        return $query->latest()->paginate($perPage);
    }

    /**
     * Create a task inside a user's project.
     */
    public function store(User $user, array $data): Task
    {
        $project = Project::where('id', $data['project_id'])
            ->where('user_id', $user->id)
            ->firstOrFail();

        return $project->tasks()->create([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'priority' => $data['priority'] ?? 'medium',
            'status' => $data['status'] ?? 'todo',
            'due_date' => $data['due_date'] ?? null,
        ]);
    }

    /**
     * Show a single task.
     */
    public function show(User $user, Task $task): Task
    {
        $this->ensureBelongsToUser($user, $task);
        return $task;
    }

    /**
     * Update a task.
     */
    public function update(User $user, Task $task, array $data): Task
    {
        $this->ensureBelongsToUser($user, $task);
        $task->update($data);
        return $task;
    }

    /**
     * Soft delete a task.
     */
    public function delete(User $user, Task $task): bool
    {
        $this->ensureBelongsToUser($user, $task);
        return (bool) $task->delete();
    }

    /**
     * Ensure task belongs to a project owned by the user.
     */
    private function ensureBelongsToUser(User $user, Task $task): void
    {
        if ($task->project->user_id !== $user->id) {
            abort(403, 'Unauthorized action on this task.');
        }
    }
}
