<?php

namespace App\Http\Resources\Project;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class ProjectResource extends JsonResource
{
    /**
     * @return array{
     *     uuid: string,
     *     title: string,
     *     description: string|null,
     *     issue_count: int,
     *     completed_issue_count: int,
     *     optimistic_hours: float,
     *     most_likely_hours: float,
     *     pessimistic_hours: float,
     *     expected_hours: float,
     *     estimated_days: float,
     *     created_at: string,
     *     updated_at: string,
     * }
     */
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->resource->uuid,
            'title' => $this->resource->title,
            'description' => $this->resource->description,
            'issue_count' => $this->resource->issue_count,
            'completed_issue_count' => $this->resource->completed_issue_count,
            'optimistic_hours' => $this->resource->optimistic_hours,
            'most_likely_hours' => $this->resource->most_likely_hours,
            'pessimistic_hours' => $this->resource->pessimistic_hours,
            'expected_hours' => $this->resource->expected_hours,
            'estimated_days' => $this->resource->estimated_days,
            'created_at' => $this->resource->created_at,
            'updated_at' => $this->resource->updated_at,
        ];
    }
}
