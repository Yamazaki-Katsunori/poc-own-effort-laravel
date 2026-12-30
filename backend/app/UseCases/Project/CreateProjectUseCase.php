<?php

namespace App\UseCases\Project;

use App\Data\Project\ProjectSummaryData;
use App\Data\Project\StoreProjectData;
use App\Models\User;
use App\Repositories\Project\ProjectRepositoryInterface;

final readonly class CreateProjectUseCase
{
    public function __construct(
        private ProjectRepositoryInterface $projectRepository,
    ) {}

    public function __invoke(User $user, StoreProjectData $data): ProjectSummaryData
    {
        return $this->projectRepository->create($user, $data);
    }
}
