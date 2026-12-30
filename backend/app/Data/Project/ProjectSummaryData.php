<?php

namespace App\Data\Project;

use App\Data\BaseData;

final readonly class ProjectSummaryData extends BaseData
{
    public function __construct(
        public string $uuid,
        public string $title,
        public ?string $description,
        public int $issue_count,
        public int $completed_issue_count,
        public float $optimistic_hours,
        public float $most_likely_hours,
        public float $pessimistic_hours,
        public float $expected_hours,
        public float $estimated_days,
        public string $created_at,
        public string $updated_at,
    ) {}
}
