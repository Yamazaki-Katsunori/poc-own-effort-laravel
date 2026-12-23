<?php

namespace App\Data\Auth;

use App\Models\User;
use Spatie\LaravelData\Data;

final class MeResponseData extends Data
{
    public function __construct(
        public readonly string $uuid,
        public readonly string $name,
        public readonly string $email,
        public readonly float $daily_working_hours,
    ) {}

    public static function fromModel(User $user): self
    {
        return new self(
            uuid: (string) $user->uuid,
            name: $user->name,
            email: $user->email,
            daily_working_hours: (float) $user->daily_working_hours,
        );
    }
}
