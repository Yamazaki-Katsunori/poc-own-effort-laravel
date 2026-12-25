<?php

namespace App\UseCases\Auth;

use App\Data\Auth\AuthUserData;
use App\Models\User;

final readonly class GetMeUseCase
{
    public function __invoke(User $user): AuthUserData
    {
        return AuthUserData::fromModel($user);
    }
}
