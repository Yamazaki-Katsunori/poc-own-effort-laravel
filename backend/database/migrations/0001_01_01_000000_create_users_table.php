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
        Schema::create('users', function (Blueprint $table) {
            $table->comment('ユーザーテーブル');

            $table->id()->comment('自動採番ID');
            $table->uuid('uuid')->unique()->comment('UUID: 一意のユーザーID');
            $table->string('name')->comment('ユーザー名');
            $table->text('email')->comment('可逆暗号化したemail（通知送信・画面表示用 ※暗号化文字列が長くなるため TEXT 型）');
            $table->char('email_hash', 64)->comment('SHA-256ハッシュ値（ログイン検索・重複登録防止用）');
            $table->timestamp('email_verified_at')->nullable()->comment('メール認証用の認証日時 (新規ユーザー登録時のメール認証で利用)');
            $table->string('password')->comment('パスワード');
            $table->decimal('daily_working_hours', 4, 1)->comment('1日の稼働時間（フェーズ3で user_settings へ切り分け検討）')->default(6);
            $table->timestamps();

        });

        // TODO: users用の制約
        DB::statement('ALTER TABLE users ADD CONSTRAINT users_daily_working_hours_check CHECK (daily_working_hours > 0 AND daily_working_hours <= 24)');

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        // TODO: 今回は"Next.js + Laravel"のステートレスAPI構成のため不要
        // Schema::create('sessions', function (Blueprint $table) {
        //     $table->string('id')->primary();
        //     $table->foreignId('user_id')->nullable()->index();
        //     $table->string('ip_address', 45)->nullable();
        //     $table->text('user_agent')->nullable();
        //     $table->longText('payload');
        //     $table->integer('last_activity')->index();
        // });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
