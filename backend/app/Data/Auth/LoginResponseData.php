<?php

namespace App\Data\Auth;

use Spatie\LaravelData\Data;

final class LoginResponseData extends Data
{
    public function __construct(
        public readonly AuthUserData $user,
        public readonly string $token,
    ) {}
}
