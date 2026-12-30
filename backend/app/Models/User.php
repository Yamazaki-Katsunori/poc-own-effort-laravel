<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Override;

#[Table('users')]
#[Fillable([
    'name',
    'email',
    'email_hash',
    'password',
    'daily_working_hours',
])]
#[Hidden([
    'password',
    'email_hash',
])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory ,HasUuids, Notifiable;

    /**
     * UUIDを自動生成するカラムの指定
     */
    #[Override]
    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email' => 'encrypted',
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'daily_working_hours' => 'decimal:1',
        ];
    }

    /**
     * emailセット時に検索・重複チェック用のSHA-256ハッシュの自動生成
     */
    #[Override]
    protected static function booted(): void
    {
        static::saving(function (User $user) {
            if ($user->isDirty('email') && filled($user->email)) {
                $user->email_hash = $user->email
                |> trim(...)
                |> strtolower(...)
                |> (fn (string $v): string => hash('sha256', $v));
            }
        });
    }

    /**
     * Relation with SkillMatrix (sort_order順)
     */
    public function skillMatrices(): HasMany
    {
        return $this->hasMany(SkillMatrix::class)->orderBy('sort_order');
    }

    /**
     * @return HasMany<Project, $this>
     */
    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }
}
