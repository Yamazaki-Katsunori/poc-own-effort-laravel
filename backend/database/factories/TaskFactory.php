<?php

namespace Database\Factories;

use App\Models\Issue;
use App\Models\Task;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Task>
 */
final class TaskFactory extends Factory
{
    protected $model = Task::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'issue_id' => Issue::factory(),
            'skill_matrix_id' => null,
            'title' => fake()->sentence(3),
            'is_completed' => false,
            'optimistic_hours' => 1.0,
            'most_likely_hours' => 2.0,
            'pessimistic_hours' => 4.0,
            'sort_order' => 0,
        ];
    }
}
