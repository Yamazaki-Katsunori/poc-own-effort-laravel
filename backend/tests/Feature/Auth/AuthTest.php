<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('正しい認証情報でログインするとユーザー情報とトークンが返却される', function () {
    // $this->withoutExceptionHandling();

    $user = User::factory()->create([
        'name' => 'テストユーザー',
        'email' => 'test@example.com',
        'password' => Hash::make('password'),
    ]);

    $response = $this->postJson('/api/login', [
        'email' => 'test@example.com',
        'password' => 'password',
    ]);

    $response
        ->assertOk()
        ->assertJsonStructure([
            'user' => ['uuid', 'name', 'email'],
            'token',
        ])
        ->assertJsonPath('user.email', 'test@example.com');
});

test('パスワードが誤っている場合は401エラーが返却される', function () {
    User::factory()->create([
        'email' => 'test@example.com',
        'password' => Hash::make('password123'),
    ]);

    $response = $this->postJson('/api/login', [
        'email' => 'test@example.com',
        'password' => 'wrong-password',
    ]);

    $response
        ->assertUnauthorized()
        ->assertJsonStructure(['message']);
});

test('必須項目が未入力の場合は422バリデーションエラーが返却される', function () {
    $response = $this->postJson('/api/login', [
        'email' => '',
        'password' => '',
    ]);

    $response
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['email', 'password']);
});

test('認証済みユーザーがログアウトするとトークンが無効化される', function () {
    $user = User::factory()->create();
    $token = $user->createToken('auth-token')->plainTextToken;

    $response = $this->withHeader('Authorization', "Bearer {$token}")
        ->postJson('/api/logout');

    $response->assertOk();
    $this->assertDatabaseCount('personal_access_tokens', 0);
});
