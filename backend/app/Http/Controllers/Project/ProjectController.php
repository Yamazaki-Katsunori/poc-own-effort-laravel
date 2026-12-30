<?php

namespace App\Http\Controllers\Project;

use App\Http\Controllers\Controller;
use App\Http\Requests\Project\StoreProjectRequest;
use App\Http\Resources\Project\ProjectResource;
use App\Models\User;
use App\UseCases\Project\CreateProjectUseCase;
use App\UseCases\Project\DeleteProjectUseCase;
use App\UseCases\Project\ListProjectsUseCase;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class ProjectController extends Controller
{
    public function __construct(
        protected readonly ListProjectsUseCase $listProjectUseCase,
        protected readonly CreateProjectUseCase $createProjectUseCase,
        protected readonly DeleteProjectUseCase $deleteProjectUseCase,
    ) {}

    /**
     * プロジェクト一覧取得（工数集計付き）
     */
    public function index(
        Request $request,
    ): JsonResponse {
        /** @var User $user */
        $user = $request->user();

        $projects = ($this->listProjectUseCase)($user);

        return ProjectResource::collection($projects)
            ->response()
            ->setStatusCode(Response::HTTP_OK);
    }

    /**
     * プロジェクト新規作成
     */
    public function store(
        StoreProjectRequest $request,
    ): JsonResponse {
        /** @var User $user */
        $user = $request->user();

        $project = ($this->createProjectUseCase)($user, $request->toDto());

        return (new ProjectResource($project))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * プロジェクト物理削除
     */
    public function destroy(
        Request $request,
        string $project,
    ): JsonResponse {
        /** @var User $user */
        $user = $request->user();

        ($this->deleteProjectUseCase)($user, $project);

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}
