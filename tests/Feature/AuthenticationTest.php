<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedRoles();
    }

    public function test_user_can_register_and_receive_a_jwt_token(): void
    {
        $response = $this->api('POST', '/api/auth/register', [
            'name' => 'Amina Rahman',
            'email' => 'amina@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.user.email', 'amina@example.com')
            ->assertJsonPath('data.user.roles.0', 'user')
            ->assertJsonStructure([
                'success',
                'message',
                'data' => ['user', 'token', 'token_type', 'expires_in'],
            ]);

        $this->assertDatabaseHas('users', ['email' => 'amina@example.com']);
        $this->assertNotEquals('password123', User::query()->where('email', 'amina@example.com')->value('password'));
    }

    public function test_register_validates_required_fields(): void
    {
        $this->api('POST', '/api/auth/register', [])
            ->assertStatus(422)
            ->assertJsonPath('success', false);
    }

    public function test_user_can_login_with_valid_credentials(): void
    {
        [$user] = $this->createUserWithRole('user', [
            'email' => 'login@example.com',
            'password' => 'password',
        ]);

        $this->api('POST', '/api/auth/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.user.email', 'login@example.com')
            ->assertJsonPath('data.token_type', 'bearer');
    }

    public function test_login_rejects_invalid_credentials(): void
    {
        $this->createUserWithRole('user', ['email' => 'login@example.com']);

        $this->api('POST', '/api/auth/login', [
            'email' => 'login@example.com',
            'password' => 'wrong-password',
        ])->assertStatus(422)
            ->assertJsonPath('success', false);
    }

    public function test_authenticated_user_can_fetch_themselves(): void
    {
        [$user, $token] = $this->createUserWithRole('user');

        $this->api('GET', '/api/auth/me', [], $token)
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.user.id', $user->id)
            ->assertJsonMissingPath('data.user.password');
    }

    public function test_user_can_refresh_a_token(): void
    {
        [, $token] = $this->createUserWithRole('user');

        $response = $this->api('POST', '/api/auth/refresh', [], $token);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonStructure(['data' => ['token']]);

        $this->assertNotSame($token, $response->json('data.token'));
    }

    public function test_user_can_logout(): void
    {
        [, $token] = $this->createUserWithRole('user');

        $this->api('POST', '/api/auth/logout', [], $token)
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->api('GET', '/api/auth/me', [], $token)
            ->assertStatus(401)
            ->assertJsonPath('success', false);
    }

    public function test_protected_routes_reject_missing_tokens(): void
    {
        $this->api('GET', '/api/auth/me')
            ->assertStatus(401)
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Unauthenticated.');
    }
}
