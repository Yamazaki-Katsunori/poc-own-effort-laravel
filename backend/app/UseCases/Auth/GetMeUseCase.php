<?php

namespace App\UseCases\Auth;

use App\Data\Auth\MeResponseData;
use App\Models\User;

final readonly class GetMeUseCase
{
    public function __invoke(User $user): MeResponseData
    {
        return MeResponseData::fromModel($user);
    }
}
