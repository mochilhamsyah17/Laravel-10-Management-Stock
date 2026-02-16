<?php

namespace App\Repositories;


use App\Models\User;
use App\Interfaces\UserRepositoryInterface;

class UserRepository implements UserRepositoryInterface
{
    public function getAllUsers()
    {
        return User::all();
    }

    public function getUserById(int $id): ?User
    {
        return User::find($id);
    }

    public function createUser(array $data): User
    {
        return User::create($data);
    }

    public function updateUser(array $data, int $id): bool
    {
        $user = $this->getUserById($id);
        return $user ? $user->update($data) : false;
    }

    public function deleteUser(int $id): bool
    {
        $user = $this->getUserById($id);
        return $user ? $user->delete() : false;
    }
}
