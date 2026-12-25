<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Resources\Auth\AuthUserResource;
use App\Models\User;
use App\UseCases\Auth\GetMeUseCase;
use Illuminate\Http\Request;
use Illuminate\Routing\Attributes\Controllers\Middleware;

#[Middleware('auth:sanctum')]
final class MeController extends Controller
{
    public function __construct(
        private readonly GetMeUseCase $getMeUseCase,
    ) {}

    public function __invoke(Request $request): AuthUserResource
    {
        /** @var User $user */
        $user = $request->user();

        return new AuthUserResource(($this->getMeUseCase)($user));
    }
}
