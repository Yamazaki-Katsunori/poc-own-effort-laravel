<?php

namespace App\UseCases\Project;

use App\Models\Project;
use App\Models\User;
use App\Repositories\Project\ProjectRepositoryInterface;
use Illuminate\Database\Eloquent\ModelNotFoundException;

final readonly class DeleteProjectUseCase
{
    public function __construct(
        private ProjectRepositoryInterface $projectRepository,
    ) {}

    public function __invoke(User $user, string $projectUuid): void
    {
        $project = $this->projectRepository->findByUuid($projectUuid);

        if (! $project instanceof Project || $project->user_id !== $user->id) {
            throw (new ModelNotFoundException)->setModel(Project::class, [$projectUuid]);
        }

        $this->projectRepository->delete($project);
    }
}
