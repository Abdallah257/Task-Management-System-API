<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Default Demo User
        $user = User::factory()->create([
            'name' => 'Demo User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
        ]);

        // Active Project with Tasks
        $project1 = Project::factory()->create([
            'user_id' => $user->id,
            'name' => 'Web App Revamp',
            'description' => 'Redesigning the task management portal interface.',
            'status' => 'active',
        ]);

        Task::factory()->create([
            'project_id' => $project1->id,
            'title' => 'Design wireframes',
            'priority' => 'high',
            'status' => 'done',
            'due_date' => Carbon::now()->subDays(2),
        ]);

        Task::factory()->create([
            'project_id' => $project1->id,
            'title' => 'Implement API Integration',
            'priority' => 'high',
            'status' => 'in_progress',
            'due_date' => Carbon::now()->addDays(3),
        ]);

        Task::factory()->create([
            'project_id' => $project1->id,
            'title' => 'Fix overdue bugs',
            'priority' => 'medium',
            'status' => 'todo',
            'due_date' => Carbon::now()->subDays(1), // Overdue task
        ]);

        // Completed Project
        $project2 = Project::factory()->create([
            'user_id' => $user->id,
            'name' => 'Mobile App MVP',
            'description' => 'Initial MVP launch for iOS & Android.',
            'status' => 'completed',
        ]);

        Task::factory()->create([
            'project_id' => $project2->id,
            'title' => 'Release v1.0 on App Store',
            'priority' => 'high',
            'status' => 'done',
            'due_date' => Carbon::now()->subWeek(),
        ]);

        // Extra random projects & tasks for demo user
        Project::factory(3)
            ->create(['user_id' => $user->id])
            ->each(function ($p) {
                Task::factory(3)->create(['project_id' => $p->id]);
            });
    }
}
