<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_get_dashboard_stats(): void
    {
        $user = User::factory()->create();
        $project = Project::factory()->create([
            'user_id' => $user->id,
            'status' => 'active',
        ]);

        Task::factory()->create([
            'project_id' => $project->id,
            'status' => 'done',
        ]);

        Task::factory()->create([
            'project_id' => $project->id,
            'status' => 'todo',
            'due_date' => now()->subDay(), // Overdue
        ]);

        Sanctum::actingAs($user);

        $response = $this->getJson('/api/v1/dashboard');

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.total_projects', 1)
            ->assertJsonPath('data.active_projects', 1)
            ->assertJsonPath('data.total_tasks', 2)
            ->assertJsonPath('data.completed_tasks', 1)
            ->assertJsonPath('data.pending_tasks', 1)
            ->assertJsonPath('data.overdue_tasks', 1);
    }
}
