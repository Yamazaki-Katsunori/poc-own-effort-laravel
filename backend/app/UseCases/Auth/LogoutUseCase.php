<?php

namespace App\UseCases\Auth;

use App\Models\User;

final readonly class LogoutUseCase
{
    public function __invoke(User $user): void
    {
        $token = $user->currentAccessToken();

        $token?->delete();
    }
}
