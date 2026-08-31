<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Services\AuthService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

class AuthController extends Controller
{
    public function __construct(
        private readonly AuthService $authService,
    ) {}

    public function register(RegisterRequest $request): JsonResponse
    {
        $result = $this->authService->register($request->validated());

        return ApiResponse::success('Registration successful.', $this->formatAuthData($result), 201);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $result = $this->authService->login($request->validated());

        return ApiResponse::success('Login successful.', $this->formatAuthData($result));
    }

    public function logout(): JsonResponse
    {
        $this->authService->logout();

        return ApiResponse::success('Logged out successfully.');
    }

    public function refresh(): JsonResponse
    {
        $result = $this->authService->refresh();

        return ApiResponse::success('Token refreshed successfully.', $this->formatAuthData($result));
    }

    public function me(): JsonResponse
    {
        $user = $this->authService->me();

        return ApiResponse::success('Authenticated user retrieved.', [
            'user' => new UserResource($user),
        ]);
    }

    /**
     * @param  array{user: \App\Models\User, token: string, token_type: string, expires_in: int}  $result
     * @return array<string, mixed>
     */
    private function formatAuthData(array $result): array
    {
        return [
            'user' => new UserResource($result['user']),
            'token' => $result['token'],
            'token_type' => $result['token_type'],
            'expires_in' => $result['expires_in'],
        ];
    }
}
