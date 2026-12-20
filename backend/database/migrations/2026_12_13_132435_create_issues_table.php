<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('issues', function (Blueprint $table) {
            $table->comment('イシューテーブル');

            $table->id()->comment('自動採番ID');
            $table->uuid('uuid')->comment('UUID: 一意のIssueID')->unique();
            $table->foreignId('project_id')->comment('プロジェクトテーブルのID: FK')->constrained()->cascadeOnDelete()->index();
            $table->string('title')->comment('Issueタイトル（空文字禁止）');
            $table->smallInteger('status')->comment('ステータス (1:未対応, 2:対応中, 3:対応完了, 4:保留)')->default(1)->index();
            $table->text('memo')->comment('Markdown形式のメモ・本文')->nullable();
            $table->date('due_date')->comment('期限日（手動設定）')->nullable();
            $table->timestamp('started_at')->comment('開始日時（「対応中」変更時に自動記録）')->nullable();
            $table->timestamp('completed_at')->comment('完了日時（「対応完了」変更時に自動記録）')->nullable();
            $table->timestamps();
        });

        // TODO: issues用の制約
        DB::statement("ALTER TABLE issues ADD CONSTRAINT issues_title_not_empty CHECK (TRIM(title) <> '')");
        DB::statement('ALTER TABLE issues ADD CONSTRAINT issues_status_check CHECK (status IN (1,2,3,4))');

        // ステータスと開始・完了日時の整合性および前後関係チェック
        DB::statement('
            ALTER TABLE issues
            ADD CONSTRAINT issues_status_dates_check
            CHECK (
                (status = 1 AND started_at IS NULL AND completed_at IS NULL)
                OR (status = 2 AND started_at IS NOT NULL AND completed_at IS NULL)
                OR (status = 3 AND started_at IS NOT NULL AND completed_at IS NOT NULL AND started_at <= completed_at)
                OR (status = 4 AND completed_at IS NULL)
            )
        ');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('issues');
    }
};
