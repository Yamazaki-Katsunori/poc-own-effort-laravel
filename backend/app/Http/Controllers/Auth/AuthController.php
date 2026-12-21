<?php

namespace App\Http\Controllers\Auth;

use App\Data\Auth\LoginRequestData;
use App\Http\Controllers\Controller;
use App\UseCases\Auth\LoginUseCase;
use App\UseCases\Auth\LogoutUseCase;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Attributes\Controllers\Middleware;

final class AuthController extends Controller
{
    public function __construct(
        private readonly LoginUseCase $loginUseCase,
        private readonly LogoutUseCase $logoutUseCase,
    ) {}

    /** login */
    public function login(LoginRequestData $data): JsonResponse
    {
        try {
            $response = ($this->loginUseCase)($data);

            return response()->json($response, Response::HTTP_OK);
        } catch (AuthenticationException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], Response::HTTP_UNAUTHORIZED);
        }
    }

    /** logout */
    #[Middleware('auth:sanctum')]
    public function logout(Request $request): JsonResponse
    {
        $user = $request->user();
        ($this->logoutUseCase)($user);

        return response()->json([
            'message' => 'ログアウトしました',
        ], Response::HTTP_OK);
    }
}
