<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Validation\ValidationException;
use PHPOpenSourceSaver\JWTAuth\Exceptions\JWTException;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

class AuthService
{
    public function __construct(
        private readonly UserRepositoryInterface $users,
    ) {}

    /**
     * @param  array{name: string, email: string, password: string}  $data
     * @return array{user: User, token: string, token_type: string, expires_in: int}
     */
    public function register(array $data): array
    {
        $user = $this->users->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
        ]);

        $this->users->assignRole($user, 'user');
        $user = $this->users->loadRoles($user);

        $token = JWTAuth::fromUser($user);

        return $this->tokenPayload($user, $token);
    }

    /**
     * @param  array{email: string, password: string}  $credentials
     * @return array{user: User, token: string, token_type: string, expires_in: int}
     */
    public function login(array $credentials): array
    {
        $token = auth('api')->attempt($credentials);

        if ($token === false) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        /** @var User $user */
        $user = auth('api')->user();
        $user = $this->users->loadRoles($user);

        return $this->tokenPayload($user, $token);
    }

    public function logout(): void
    {
        try {
            auth('api')->logout();
        } catch (JWTException) {
            throw new AuthenticationException('Unable to logout. Token is invalid.');
        }
    }

    /**
     * @return array{user: User, token: string, token_type: string, expires_in: int}
     */
    public function refresh(): array
    {
        try {
            $token = auth('api')->refresh();
        } catch (JWTException) {
            throw new AuthenticationException('Unable to refresh token.');
        }

        /** @var User $user */
        $user = auth('api')->setToken($token)->user();
        $user = $this->users->loadRoles($user);

        return $this->tokenPayload($user, $token);
    }

    public function me(): User
    {
        /** @var User $user */
        $user = auth('api')->user();

        return $this->users->loadRoles($user);
    }

    /**
     * @return array{user: User, token: string, token_type: string, expires_in: int}
     */
    private function tokenPayload(User $user, string $token): array
    {
        return [
            'user' => $user,
            'token' => $token,
            'token_type' => 'bearer',
            'expires_in' => auth('api')->factory()->getTTL() * 60,
        ];
    }
}
