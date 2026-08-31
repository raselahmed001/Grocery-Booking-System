<?php

namespace App\Repositories\Interfaces;

use App\Models\User;

interface UserRepositoryInterface
{
    public function create(array $data): User;

    public function findByEmail(string $email): ?User;

    public function assignRole(User $user, string $roleSlug): void;

    public function loadRoles(User $user): User;
}
