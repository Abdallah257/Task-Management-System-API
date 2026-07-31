<?php

namespace Database\Factories;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Task>
 */
class TaskFactory extends Factory
{
    protected $model = Task::class;

    public function definition(): array
    {
        return [
            'project_id' => Project::factory(),
            'title' => 'Task Title ' . rand(1, 100),
            'description' => 'Sample task description.',
            'priority' => 'medium',
            'status' => 'todo',
            'due_date' => now()->addDays(7),
        ];
    }
}
