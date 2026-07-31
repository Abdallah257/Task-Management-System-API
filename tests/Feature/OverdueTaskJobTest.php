<?php

namespace Tests\Feature;

use App\Jobs\CheckOverdueTasksJob;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Notifications\TaskOverdueNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class OverdueTaskJobTest extends TestCase
{
    use RefreshDatabase;

    public function test_overdue_task_notification_is_stored_in_database(): void
    {
        $user = User::factory()->create();
        $project = Project::factory()->create(['user_id' => $user->id]);

        $overdueTask = Task::factory()->create([
            'project_id' => $project->id,
            'title' => 'Overdue Feature',
            'status' => 'todo',
            'due_date' => now()->subDays(2),
        ]);

        $job = new CheckOverdueTasksJob();
        $job->handle();

        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $user->id,
            'notifiable_type' => User::class,
        ]);
    }

    public function test_user_can_fetch_and_mark_notifications_as_read(): void
    {
        $user = User::factory()->create();
        $project = Project::factory()->create(['user_id' => $user->id]);
        $task = Task::factory()->create([
            'project_id' => $project->id,
            'due_date' => now()->subDay(),
        ]);

        $user->notify(new TaskOverdueNotification($task));

        Sanctum::actingAs($user);

        // Fetch notifications
        $response = $this->getJson('/api/v1/notifications');
        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonCount(1, 'data');

        $notificationId = $response->json('data.0.id');

        // Mark as read
        $markResponse = $this->patchJson('/api/v1/notifications/' . $notificationId . '/read');
        $markResponse->assertStatus(200)
            ->assertJsonPath('success', true);

        $this->assertNotNull($user->notifications()->find($notificationId)->read_at);
    }
}
