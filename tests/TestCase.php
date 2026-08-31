<?php

namespace Tests;

use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Testing\TestResponse;

abstract class TestCase extends BaseTestCase
{
    protected function seedRoles(): void
    {
        $this->seed(RoleSeeder::class);
    }

    /**
     * @param  array<string, mixed>  $attributes
     * @return array{0: User, 1: string}
     */
    protected function createUserWithRole(string $role = 'user', array $attributes = []): array
    {
        $user = User::factory()->create($attributes);
        $roleId = Role::query()->where('slug', $role)->value('id');
        $user->roles()->attach($roleId);
        $user->load('roles');

        $token = auth('api')->login($user);

        return [$user, $token];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected function api(string $method, string $uri, array $data = [], ?string $token = null): TestResponse
    {
        $headers = ['Accept' => 'application/json'];

        if ($token) {
            $headers['Authorization'] = 'Bearer '.$token;
        }

        return $this->withHeaders($headers)->json($method, $uri, $data);
    }
}
