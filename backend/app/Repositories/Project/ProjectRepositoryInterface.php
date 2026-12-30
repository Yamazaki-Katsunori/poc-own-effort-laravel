<?php

namespace App\Repositories\Project;

use App\Data\Project\ProjectSummaryData;
use App\Data\Project\StoreProjectData;
use App\Models\Project;
use App\Models\User;
use Illuminate\Support\Collection;

interface ProjectRepositoryInterface
{
    /**
     * ログインユーザー所有のプロジェクト一覧を工数集計付きで取得する
     *
     * @return Collection<int, ProjectSummaryData>
     */
    public function getSummariesByUser(User $user): Collection;

    /**
     * プロジェクトを新規作成し、サマリーDTOとして返す
     */
    public function create(User $user, StoreProjectData $data): ProjectSummaryData;

    /**
     * UUID でプロジェクトを取得する（存在しない場合は null）
     */
    public function findByUuid(string $uuid): ?Project;

    /**
     * プロジェクトを物理削除する
     */
    public function delete(Project $project): void;
}
