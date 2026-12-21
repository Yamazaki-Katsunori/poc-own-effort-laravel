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
        $emailHash = hash('sha256', mb_strtolower($data->email));
        $user = $this->userRepository->findByEmailHash($emailHash);

        // 一時的なデバッグログ（確認後削除）
        logger()->debug('LoginDebug', [
            'db_name' => config('database.connections.pgsql.database'),
            'email_hash' => $emailHash,
            'user_found' => $user !== null,
            'password_input' => $data->password,
            'password_db' => $user?->password,
            'hash_check' => $user ? Hash::check($data->password, $user->password) : false,
        ]);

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
