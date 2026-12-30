<?php

namespace App\Repositories\Project;

use App\Data\Project\ProjectSummaryData;
use App\Data\Project\StoreProjectData;
use App\Enums\IssueStatus;
use App\Models\Project;
use App\Models\User;
use Illuminate\Support\Collection;

final class ProjectRepository implements ProjectRepositoryInterface
{
    private const int HOURS_PRECISION = 1;

    private const int PERT_MOST_LIKELY_WEIGHT = 4;

    private const int PERT_DIVISOR = 6;

    /**
     * @return Collection<int, ProjectSummaryData>
     */
    public function getSummariesByUser(User $user): Collection
    {
        $dailyWorkingHours = (float) $user->daily_working_hours;

        $projects = Project::query()
            ->where('user_id', $user->id)
            ->withCount([
                'issues',
                'issues as completed_issues_count' => function ($query): void {
                    $query->where('status', IssueStatus::Done->value);
                },
            ])
            ->withSum('tasks as optimistic_hours_sum', 'optimistic_hours')
            ->withSum('tasks as most_likely_hours_sum', 'most_likely_hours')
            ->withSum('tasks as pessimistic_hours_sum', 'pessimistic_hours')
            ->orderByDesc('created_at')
            ->get();

        return $projects->map(
            fn (Project $project): ProjectSummaryData => $this->toSummaryData($project, $dailyWorkingHours),
        );
    }

    public function create(User $user, StoreProjectData $data): ProjectSummaryData
    {
        $project = Project::query()->create([
            'user_id' => $user->id,
            'title' => $data->title,
            'description' => $data->description,
        ]);

        // 作成直後は配下 Issue / Task が 0 件なので集計値も 0.0 で初期化
        return $this->toSummaryData($project, (float) $user->daily_working_hours);
    }

    public function findByUuid(string $uuid): ?Project
    {
        return Project::query()
            ->where('uuid', $uuid)
            ->first();
    }

    public function delete(Project $project): void
    {
        $project->delete();
    }

    private function toSummaryData(Project $project, float $dailyWorkingHours): ProjectSummaryData
    {
        $rawOptimistic = (float) ($project->optimistic_hours_sum ?? 0.0);
        $rawMostLikely = (float) ($project->most_likely_hours_sum ?? 0.0);
        $rawPessimistic = (float) ($project->pessimistic_hours_sum ?? 0.0);

        $expected = $this->calculatePertExpectedHours(
            $rawOptimistic,
            $rawMostLikely,
            $rawPessimistic,
        ) |> $this->roundHours(...);

        $estimatedDays = $this->calculateEstimatedDays($expected, $dailyWorkingHours)
            |> $this->roundHours(...);

        return new ProjectSummaryData(
            uuid: $project->uuid,
            title: $project->title,
            description: $project->description,
            issue_count: (int) ($project->issues_count ?? 0),
            completed_issue_count: (int) ($project->completed_issues_count ?? 0),
            optimistic_hours: $rawOptimistic |> $this->roundHours(...),
            most_likely_hours: $rawMostLikely |> $this->roundHours(...),
            pessimistic_hours: $rawPessimistic |> $this->roundHours(...),
            expected_hours: $expected,
            estimated_days: $estimatedDays,
            created_at: $project->created_at?->toISOString() ?? '',
            updated_at: $project->updated_at?->toISOString() ?? '',
        );
    }

    private function calculatePertExpectedHours(
        float $optimistic,
        float $mostLikely,
        float $pessimistic,
    ): float {
        return ($optimistic + self::PERT_MOST_LIKELY_WEIGHT * $mostLikely + $pessimistic)
            / self::PERT_DIVISOR;
    }

    private function calculateEstimatedDays(float $expectedHours, float $dailyWorkingHours): float
    {
        if ($dailyWorkingHours <= 0.0) {
            return 0.0;
        }

        return $expectedHours / $dailyWorkingHours;
    }

    private function roundHours(float $value): float
    {
        return round($value, self::HOURS_PRECISION);
    }
}
