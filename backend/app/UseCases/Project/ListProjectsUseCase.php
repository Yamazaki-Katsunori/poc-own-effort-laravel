<?php

namespace App\UseCases\Project;

use App\Data\Project\ProjectSummaryData;
use App\Models\User;
use App\Repositories\Project\ProjectRepositoryInterface;
use Illuminate\Support\Collection;

final readonly class ListProjectsUseCase
{
    public function __construct(
        private ProjectRepositoryInterface $projectRepository,
    ) {}

    /**
     * @return Collection<int, ProjectSummaryData>
     */
    public function __invoke(User $user): Collection
    {
        return $this->projectRepository->getSummariesByUser($user);
    }
}
