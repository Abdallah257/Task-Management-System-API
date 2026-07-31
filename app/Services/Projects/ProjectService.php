<?php

namespace App\Services\Projects;

use App\Models\Project;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ProjectService
{
    /**
     * List projects for a user.
     */
    public function list(User $user, int $perPage = 15): LengthAwarePaginator
    {
        return $user->projects()
            ->withCount('tasks')
            ->latest()
            ->paginate($perPage);
    }

    /**
     * Create a project for a user.
     */
    public function store(User $user, array $data): Project
    {
        return $user->projects()->create([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'status' => $data['status'] ?? 'active',
        ]);
    }

    /**
     * Show a project with its tasks.
     */
    public function show(User $user, Project $project): Project
    {
        $this->ensureBelongsToUser($user, $project);
        return $project->load('tasks');
    }

    /**
     * Update a project.
     */
    public function update(User $user, Project $project, array $data): Project
    {
        $this->ensureBelongsToUser($user, $project);
        $project->update($data);
        return $project;
    }

    /**
     * Soft delete a project.
     */
    public function delete(User $user, Project $project): bool
    {
        $this->ensureBelongsToUser($user, $project);
        return (bool) $project->delete();
    }

    /**
     * Ensure the project belongs to the user.
     */
    private function ensureBelongsToUser(User $user, Project $project): void
    {
        if ($project->user_id !== $user->id) {
            abort(403, 'Unauthorized action on this project.');
        }
    }
}
