<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rawEmail = 'test@example.com';
        $emailHash = $rawEmail
           |> trim(...)
           |> strtolower(...)
           |> (fn (string $v): string => hash('sha256', $v));

        User::firstOrCreate(
            ['email_hash' => $emailHash],
            [
                'name' => '開発 太郎',
                'email' => $rawEmail,
                'email_verified_at' => now(),
                'password' => 'password', // Userモデルの 'hashed' キャストで自動ハッシュ化
                'daily_working_hours' => 6.0,
            ],
        );
    }
}
