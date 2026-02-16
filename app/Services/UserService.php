<?php

namespace App\Services;

use App\Repositories\UserRepository;

class UserService
{
    public function __construct(
        private UserRepository $repository
    ) {}

    public function getAllUsers()
    {
        return $this->repository->getAllUsers();
    }

    public function getUserById($id)
    {
        return $this->repository->getUserById($id);
    }

    public function createUser($request)
    {
        return $this->repository->createUser($request);
    }

    public function updateUser($request, $id)
    {
        return $this->repository->updateUser($request, $id);
    }

    public function deleteUser($id)
    {
        return $this->repository->deleteUser($id);
    }
}
