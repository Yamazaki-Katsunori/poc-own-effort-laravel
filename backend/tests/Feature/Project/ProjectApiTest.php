<?php

use App\Models\Issue;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

describe('GET /api/projects', function (): void {
    it('ログインユーザーのプロジェクト一覧をIssue数と三点見積もり集計工数付きで取得できること', function (): void {
        $user = User::factory()->create([
            'daily_working_hours' => 6.0,
        ]);
        $otherUser = User::factory()->create();

        // 対象ユーザーのプロジェクト1（Issue 2件: 未完了1・完了1、Task 2件）
        $projectWithTasks = Project::factory()->for($user)->create([
            'title' => 'メインプロジェクト',
            'description' => '工数集計テスト用',
        ]);

        $todoIssue = Issue::factory()->for($projectWithTasks)->create();
        $doneIssue = Issue::factory()->for($projectWithTasks)->done()->create();

        // Task1: O=1.0, M=2.0, P=3.0 / Task2: O=2.0, M=4.0, P=6.0
        // 合計: O=3.0, M=6.0, P=9.0 -> 期待値 = (3 + 24 + 9) / 6 = 6.0h -> 稼働日数 = 6.0 / 6.0 = 1.0日
        Task::factory()->for($todoIssue)->create([
            'optimistic_hours' => 1.0,
            'most_likely_hours' => 2.0,
            'pessimistic_hours' => 3.0,
        ]);
        Task::factory()->for($doneIssue)->create([
            'optimistic_hours' => 2.0,
            'most_likely_hours' => 4.0,
            'pessimistic_hours' => 6.0,
        ]);

        // 対象ユーザーのプロジェクト2（Issue・Task なし -> すべて 0）
        $emptyProject = Project::factory()->for($user)->create([
            'title' => '空のプロジェクト',
        ]);

        // 他ユーザーのプロジェクト（レスポンスに含まれないこと）
        Project::factory()->for($otherUser)->create([
            'title' => '他ユーザーのプロジェクト',
        ]);

        $response = $this->actingAs($user, 'sanctum')
            ->getJson('/api/projects');

        $response->assertOk()
            ->assertJsonCount(2);

        $projects = collect($response->json());

        $target1 = $projects->firstWhere('uuid', $projectWithTasks->uuid);
        expect($target1)->not->toBeNull()
            ->and($target1['title'])->toBe('メインプロジェクト')
            ->and($target1['description'])->toBe('工数集計テスト用')
            ->and($target1['issue_count'])->toBe(2)
            ->and($target1['completed_issue_count'])->toBe(1)
            ->and((float) $target1['optimistic_hours'])->toBe(3.0)
            ->and((float) $target1['most_likely_hours'])->toBe(6.0)
            ->and((float) $target1['pessimistic_hours'])->toBe(9.0)
            ->and((float) $target1['expected_hours'])->toBe(6.0)
            ->and((float) $target1['estimated_days'])->toBe(1.0);

        $target2 = $projects->firstWhere('uuid', $emptyProject->uuid);
        expect($target2)->not->toBeNull()
            ->and($target2['issue_count'])->toBe(0)
            ->and($target2['completed_issue_count'])->toBe(0)
            ->and((float) $target2['expected_hours'])->toBe(0.0)
            ->and((float) $target2['estimated_days'])->toBe(0.0);
    });

    it('未認証の場合は 401 を返すこと', function (): void {
        $this->getJson('/api/projects')
            ->assertUnauthorized();
    });
});

describe('POST /api/projects', function (): void {
    it('プロジェクトを新規作成し、UUIDと初期集計値を含むレスポンスを返すこと', function (): void {
        $user = User::factory()->create();

        $payload = [
            'title' => '新規開発プロジェクト',
            'description' => 'プロジェクトの概要テキスト',
        ];

        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/projects', $payload);

        $response->assertCreated()
            ->assertJsonPath('title', '新規開発プロジェクト')
            ->assertJsonPath('description', 'プロジェクトの概要テキスト')
            ->assertJsonPath('issue_count', 0)
            ->assertJsonPath('completed_issue_count', 0);

        $uuid = $response->json('uuid');
        expect(Str::isUuid($uuid))->toBeTrue();

        $this->assertDatabaseHas('projects', [
            'uuid' => $uuid,
            'user_id' => $user->id,
            'title' => '新規開発プロジェクト',
            'description' => 'プロジェクトの概要テキスト',
        ]);
    });

    it('バリデーションエラー時に 422 を返すこと', function (array $payload, string $errorField): void {
        $user = User::factory()->create();

        $this->actingAs($user, 'sanctum')
            ->postJson('/api/projects', $payload)
            ->assertUnprocessable()
            ->assertJsonValidationErrors([$errorField]);
    })->with([
        'title が未指定' => [['description' => '説明のみ'], 'title'],
        'title が空文字' => [['title' => ''], 'title'],
        'title が空白のみ' => [['title' => '   '], 'title'],
        'title が256文字以上' => [['title' => str_repeat('あ', 256)], 'title'],
    ]);
});

describe('DELETE /api/projects/{project}', function (): void {
    it('自身のプロジェクトを削除すると配下のIssueとTaskもカスケード削除されること', function (): void {
        $user = User::factory()->create();
        $project = Project::factory()->for($user)->create();
        $issue = Issue::factory()->for($project)->create();
        $task = Task::factory()->for($issue)->create();

        $this->actingAs($user, 'sanctum')
            ->deleteJson("/api/projects/{$project->uuid}")
            ->assertNoContent();

        $this->assertDatabaseMissing('projects', ['id' => $project->id]);
        $this->assertDatabaseMissing('issues', ['id' => $issue->id]);
        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    });

    it('他ユーザーのプロジェクトは削除できず 404 を返すこと', function (): void {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $otherProject = Project::factory()->for($otherUser)->create();

        $this->actingAs($user, 'sanctum')
            ->deleteJson("/api/projects/{$otherProject->uuid}")
            ->assertNotFound();

        $this->assertDatabaseHas('projects', ['id' => $otherProject->id]);
    });

    it('存在しないUUIDを指定した場合は 404 を返すこと', function (): void {
        $user = User::factory()->create();
        $nonExistentUuid = (string) Str::uuid();

        $this->actingAs($user, 'sanctum')
            ->deleteJson("/api/projects/{$nonExistentUuid}")
            ->assertNotFound();
    });
});
