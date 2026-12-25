<?php

namespace App\UseCases\Auth;

use App\Data\Auth\AuthUserData;
use App\Data\Auth\LoginRequestData;
use App\Data\Auth\LoginResponseData;
use App\Repositories\User\UserRepositoryInterface;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Hash;

final readonly class LoginUseCase
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        private UserRepositoryInterface $userRepository,
    ) {}

    /**
     * __invoke を利用して定義
     */
    public function __invoke(LoginRequestData $data): LoginResponseData
    {
        $emailHash = $data->email
        |>mb_strtolower(...)
        |> (fn ($value): string => hash('sha256', $value));

        $user = $this->userRepository->findByEmailHash($emailHash);

        if (! $user || ! Hash::check($data->password, $user->password)) {
            throw new AuthenticationException(__('auth.failed'));
        }

        $token = $user->createToken('auth-token')->plainTextToken;

        return new LoginResponseData(
            user: AuthUserData::fromModel($user),
            token: $token,
        );
    }
}
