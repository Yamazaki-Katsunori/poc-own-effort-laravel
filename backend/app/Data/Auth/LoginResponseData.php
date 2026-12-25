<?php

namespace App\Data\Auth;

use App\Data\BaseData;

final readonly class LoginResponseData extends BaseData
{
    public function __construct(
        public readonly AuthUserData $user,
        public readonly string $token,
    ) {}
}
