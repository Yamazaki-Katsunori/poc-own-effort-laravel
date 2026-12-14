<?php

namespace Database\Seeders;

use App\Enums\ExperienceType;
use App\Models\User;
use Illuminate\Database\Seeder;

class SkillMatrixSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // テストデータに紐づけるユーザーをemailから検索する事前準備
        $rawEmail = 'test@example.com';
        $emailHash = $rawEmail |> trim(...) |> strtolower(...) |> (fn (string $v): string => hash('sha256', $v));

        $user = User::where('email_hash', $emailHash)->first();

        if (! $user || $user->skillMatrices()->exists()) {
            return;
        }

        $user->skillMatrices()->createMany([
            [
                'name' => '実装経験あり × 既知技術',
                'implementation_exp' => ExperienceType::Yes,
                'tech_exp' => ExperienceType::Yes,
                'most_likely_multiplier' => 1.10,
                'pessimistic_multiplier' => 1.30,
                'description' => '過去に同様の機能・技術での実装経験があり、手順が明確なタスク',
                'sort_order' => 1,
            ],
            [
                'name' => '実装経験あり × 未知技術',
                'implementation_exp' => ExperienceType::Yes,
                'tech_exp' => ExperienceType::No,
                'most_likely_multiplier' => 1.30,
                'pessimistic_multiplier' => 1.80,
                'description' => 'ロジックや要件の実装経験はあるが、新しいライブラリやフレームワークを使うタスク',
                'sort_order' => 2,
            ],
            [
                'name' => '実装経験なし × 既知技術',
                'implementation_exp' => ExperienceType::No,
                'tech_exp' => ExperienceType::Yes,
                'most_likely_multiplier' => 1.40,
                'pessimistic_multiplier' => 2.00,
                'description' => '技術スタックには慣れているが、未経験の業務ロジックや設計を含むタスク',
                'sort_order' => 3,
            ],
            [
                'name' => '実装経験なし × 未知技術',
                'implementation_exp' => ExperienceType::No,
                'tech_exp' => ExperienceType::No,
                'most_likely_multiplier' => 1.80,
                'pessimistic_multiplier' => 3.00,
                'description' => '要件・技術ともに初挑戦であり、調査や検証（スパイク）が多く発生するタスク',
                'sort_order' => 4,
            ],
        ]);

    }
}
