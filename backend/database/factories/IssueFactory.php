<?php

namespace Database\Factories;

use App\Enums\IssueStatus;
use App\Models\Issue;
use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Issue>
 */
final class IssueFactory extends Factory
{
    protected $model = Issue::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'uuid' => (string) Str::uuid(),
            'project_id' => Project::factory(),
            'title' => fake()->sentence(4),
            'status' => IssueStatus::Todo,
            'memo' => fake()->optional()->paragraph(),
            'due_date' => null,
            'started_at' => null,
            'completed_at' => null,
        ];
    }

    public function inProgress(): static
    {
        return $this->state(fn (): array => [
            'status' => IssueStatus::InProgress,
            'started_at' => now()->subHour(),
            'completed_at' => null,
        ]);
    }

    public function done(): static
    {
        return $this->state(fn (): array => [
            'status' => IssueStatus::Done,
            'started_at' => now()->subHours(2),
            'completed_at' => now(),
        ]);
    }
}
