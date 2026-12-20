<?php

namespace App\Http\Controllers\Auth;

use App\Data\Auth\AuthUserData;
use App\Data\Auth\LoginRequestData;
use App\Data\Auth\LoginResponseData;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;

final class AuthController extends Controller
{
    public function __construct() {}

    /** login */
    public function login(LoginRequestData $data): JsonResponse
    {
        $emailHash = $data->email
        |> mb_strtolower(...)
        |> (fn (string $v) => hash('sha256', $v));

        /**
         * FIXME: Repository / Entityから実行するように調整する予定
         */
        $user = User::query()->where('email_hash', $emailHash)->first();

        if (! $user || ! Hash::check($data->password, $user->password)) {
            return response()->json([
                'message' => __('auth.failed'),

            ],
                Response::HTTP_UNAUTHORIZED);
        }

        // Sanctum でアクセストークンを発行
        $token = $user->createToken('auth-token')->plainTextToken;

        $response = new LoginResponseData(
            user: AuthUserData::fromModel($user),
            token: $token,
        );

        return response()->json($response, Response::HTTP_OK);

    }

    /** logout */
    public function logout(Request $request): JsonResponse
    {
        $request->user()?->currentAccessToken()?->delete();

        return response()->json([
            'message' => 'ログアウトしました。',
        ], Response::HTTP_OK);
    }
}
