<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);

describe('GET /api/me', function () {

    it('認証済みユーザー自身の情報を取得できること', function () {
        $user = User::factory()->create([
            'name' => '山田 太郎',
            'email' => 'taro@example.com',
            'daily_working_hours' => 6.0,
        ]);

        Sanctum::actingAs($user);

        $response = $this->getJson('/api/me');

        $response
            ->assertOk()
            ->assertExactJson([
                'uuid' => (string) $user->uuid,
                'name' => '山田 太郎',
                'email' => 'taro@example.com',
                'daily_working_hours' => 6.0,
            ]);
    });

    it('未認証の場合は401エラーを返すこと', function () {
        $response = $this->getJson('/api/me');

        $response->assertUnauthorized();
    });
});
