<?php

namespace App\Interfaces;

use App\Models\User;

interface UserRepositoryInterface
{
    public function getAllUsers();
    public function getUserById(int $id): ?User;
    public function createUser(array $data): User;
    public function updateUser(array $data, int $id): bool;
    public function deleteUser(int $id): bool;
}
