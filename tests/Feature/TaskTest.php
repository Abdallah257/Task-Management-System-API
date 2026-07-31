<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_task_for_own_project(): void
    {
        $user = User::factory()->create();
        $project = Project::factory()->create(['user_id' => $user->id]);

        Sanctum::actingAs($user);

        $response = $this->postJson('/api/v1/tasks', [
            'project_id' => $project->id,
            'title' => 'Build REST API',
            'priority' => 'high',
            'status' => 'in_progress',
            'due_date' => now()->addDays(5)->toDateTimeString(),
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.title', 'Build REST API');
    }

    public function test_user_can_filter_tasks_by_status_and_priority(): void
    {
        $user = User::factory()->create();
        $project = Project::factory()->create(['user_id' => $user->id]);

        Task::factory()->create([
            'project_id' => $project->id,
            'title' => 'Urgent Fix',
            'status' => 'todo',
            'priority' => 'high',
        ]);

        Task::factory()->create([
            'project_id' => $project->id,
            'title' => 'Regular Documentation',
            'status' => 'done',
            'priority' => 'low',
        ]);

        Sanctum::actingAs($user);

        $response = $this->getJson('/api/v1/tasks?status=todo&priority=high');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.title', 'Urgent Fix');
    }

    public function test_user_can_search_tasks_by_title(): void
    {
        $user = User::factory()->create();
        $project = Project::factory()->create(['user_id' => $user->id]);

        Task::factory()->create([
            'project_id' => $project->id,
            'title' => 'Implement Swagger UI',
        ]);

        Task::factory()->create([
            'project_id' => $project->id,
            'title' => 'Database Backup',
        ]);

        Sanctum::actingAs($user);

        $response = $this->getJson('/api/v1/tasks?search=Swagger');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.title', 'Implement Swagger UI');
    }
}
