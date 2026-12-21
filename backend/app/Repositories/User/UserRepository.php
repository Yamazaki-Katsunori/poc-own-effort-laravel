<?php

namespace App\Repositories\User;

use App\Models\User;

final class UserRepository implements UserRepositoryInterface
{
    public function findByEmailHash(string $emailHash): ?User
    {
        return User::query()->where('email_hash', $emailHash)->first();
    }
}
