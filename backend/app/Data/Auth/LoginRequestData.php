<?php

namespace App\Data\Auth;

use App\Data\BaseData;
use Spatie\LaravelData\Attributes\Validation\Email;
use Spatie\LaravelData\Attributes\Validation\Max;
use Spatie\LaravelData\Attributes\Validation\Min;
use Spatie\LaravelData\Attributes\Validation\Required;

/**
 * LoginRequestDTO
 * TODO: ログイン画面から受け取るデータ構造
 */
final readonly class LoginRequestData extends BaseData
{
    public function __construct(
        #[Required, Email, Max(255)]
        public readonly string $email,

        #[Required, Min(8), Max(255)]
        public readonly string $password,
    ) {}
}
