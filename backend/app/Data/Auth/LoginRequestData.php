<?php

namespace App\Data\Auth;

use App\Data\BaseData;

/**
 * LoginRequestDTO
 * TODO: ログイン画面から受け取るデータ構造
 */
final readonly class LoginRequestData extends BaseData
{
    public function __construct(
        public readonly string $email,
        public readonly string $password,
    ) {}
}
