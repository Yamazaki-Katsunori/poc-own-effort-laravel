<?php

namespace App\Data\Auth;

use App\Data\BaseData;
use App\Models\User;

final readonly class AuthUserData extends BaseData
{
    public function __construct(
        public readonly string $id,
        public readonly string $name,
        public readonly string $email,
    ) {}

    /**
     * FIXME: 一旦モデルからとしているが、Entityからに変更しようと思っている
     */
    public static function fromModel(User $user): self
    {
        return new self(
            id: (string) $user->id,
            name: $user->name,
            email: $user->email,
        );
    }
}
