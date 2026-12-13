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
        Schema::create('projects', function (Blueprint $table) {
            $table->comment('プロジェクト管理テーブル');

            $table->id()->comment('自動採番ID');
            $table->uuid('uuid')->comment('UUID: 一意のプロジェクトID')->unique();
            $table->foreignId('user_id')->comment('ユーザーテーブルのID : FK')->constrained()->cascadeOnDelete()->index();
            $table->string('title')->comment('プロジェクト名（空文字禁止）');
            $table->text('description')->comment('プロジェクトの概要・内容')->nullable();
            $table->timestamps();

        });

        // TODO: projects用の制約
        DB::statement("ALTER TABLE projects ADD CONSTRAINT projects_title_not_empty CHECK (TRIM(title) <> '')");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
