<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Resources\Auth\LoginResource;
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
    public function login(LoginRequest $loginRequest): LoginResource|JsonResponse
    {
        try {
            $response = ($this->loginUseCase)($loginRequest->toDto());

            return new LoginResource($response);

            // return response()->json($response, Response::HTTP_OK);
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
