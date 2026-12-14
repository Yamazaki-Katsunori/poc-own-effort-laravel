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
        Schema::create('skill_matrices', function (Blueprint $table) {
            $table->comment('スキル_マトリクステーブル');

            $table->id()->comment('自動採番ID');
            $table->foreignId('user_id')->comment('ユーザーテーブルのID: FK')->constrained()->cascadeOnDelete()->index();
            $table->string('name')->comment('マトリクス名（例: 実装経験あり × 既知技術）');
            $table->smallInteger('implementation_exp')->comment('実装経験区分（1: あり / 2: なし）');
            $table->smallInteger('tech_exp')->comment('技術経験区分（1: あり / 2: なし）');
            $table->decimal('most_likely_multiplier', 4, 2)->comment('最頻値の割増係数（例: 1.20 倍）')->default(1);
            $table->decimal('pessimistic_multiplier', 4, 2)->comment('最悪値の割増係数（例: 2.50 倍）')->default(1);
            $table->string('description')->comment('判断基準の補足説明')->nullable()->default(null);
            $table->integer('sort_order')->comment('プルダウン表示時の並び順')->default(0);

            $table->timestamps();
        });

        // TODO: skill_matrices用の制約
        DB::statement("
            ALTER TABLE skill_matrices
            ADD CONSTRAINT skill_matrices_name_not_empty_check
            CHECK (TRIM(name) <> '')
        ");

        // 経験区分の値域チェック
        DB::statement('
            ALTER TABLE skill_matrices
            ADD CONSTRAINT skill_matrices_experience_range_check
            CHECK (implementation_exp IN (1, 2) AND tech_exp IN (1, 2))
        ');

        // 割増係数の下限および大小関係チェック
        DB::statement('
            ALTER TABLE skill_matrices
            ADD CONSTRAINT skill_matrices_multipliers_order_check
            CHECK (
                most_likely_multiplier >= 1.00
                AND pessimistic_multiplier >= most_likely_multiplier
            )
        ');

        // 表示順の非負チェック
        DB::statement('
            ALTER TABLE skill_matrices
            ADD CONSTRAINT skill_matrices_sort_order_check
            CHECK (sort_order >= 0)
        ');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('skill_matrices');
    }
};
