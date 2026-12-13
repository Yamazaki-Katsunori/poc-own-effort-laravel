<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->comment('タスクテーブル');

            $table->id()->comment('自動採番ID');

            $table->foreignId('issue_id')
                ->comment('IssueテーブルのID: FK')
                ->index()
                ->constrained()
                ->cascadeOnDelete();

            // カラム名は単数形の skill_matrix_id に統一（constrained() が自動で skill_matrices を参照します）
            $table->foreignId('skill_matrix_id')
                ->nullable()
                ->default(null)
                ->comment('Skill_MatricesテーブルのID: FK')
                ->index()
                ->constrained()
                ->nullOnDelete();

            $table->string('title')->comment('タスクタイトル（最小単位の作業項目名）');
            $table->boolean('is_completed')->comment('タスク完了チェックボックス用')->default(false);
            $table->decimal('optimistic_hours', 5, 1)->comment('最良値（ユーザー入力基準値・時間単位）')->default(0);
            $table->decimal('most_likely_hours', 5, 1)->comment('最頻値（時間単位）')->default(0);
            $table->decimal('pessimistic_hours', 5, 1)->comment('最悪値（時間単位）')->default(0);
            $table->integer('sort_order')->comment('UI上の表示順制御用')->default(0);
            $table->timestamps();
        });

        // TODO: tasks用の制約
        DB::statement("ALTER TABLE tasks ADD CONSTRAINT tasks_title_not_empty CHECK (TRIM(title) <> '')");

        // 1. 三点見積もりの非負および大小関係チェック
        DB::statement('
            ALTER TABLE tasks
            ADD CONSTRAINT tasks_hours_order_check
            CHECK (
                optimistic_hours >= 0
                AND most_likely_hours >= optimistic_hours
                AND pessimistic_hours >= most_likely_hours
            )
        ');

        // 2. 表示順の非負チェック
        DB::statement('
            ALTER TABLE tasks
            ADD CONSTRAINT tasks_sort_order_check
            CHECK (sort_order >= 0)
        ');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
