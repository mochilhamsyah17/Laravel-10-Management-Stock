<?php

namespace App\Services;

use App\Models\Category;
use App\Repositories\CategoryRepository;
use Illuminate\Database\Eloquent\Collection;

class CategoryService
{
    public function __construct(
        private CategoryRepository $categoryRepository
    ) {}
    public function getAllCategories(AuthService $authService)
    {
        if (!$authService->isAuthenticated()) {
            return redirect()->back()->withErrors(['error' => 'User not authenticated.']);
        }
        return $this->categoryRepository->getAllCategories();
    }

    public function getCategoriesByCompany(AuthService $authService)
    {
        if (! $authService->isAuthenticated()) {
            return redirect()->back()->withErrors(['error' => 'User not authenticated.']);
        }
        $user = $authService->getAuthenticatedUser();

        return $this->categoryRepository->getCategoriesByCompany($user);
    }

    public function createCategory($request, AuthService $authService): Category
    {
        if (! $authService->isAuthenticated()) {
            throw new \Exception('User not authenticated.');
        }

        $user = $authService->getAuthenticatedUser();
        return $this->categoryRepository->createCategory($request, $user);
    }

    public function updateCategory(int $categoryId, array $data, AuthService $authService): ?Category
    {
        if (! $authService->isAuthenticated()) {
            throw new \Exception('User not authenticated.');
        }

        return $this->categoryRepository->updateCategory($categoryId, $data);
    }
    public function deleteCategory(int $categoryId, AuthService $authService)
    {
        if (!$authService->isAuthenticated()) {
            throw new \Exception('User not authenticated.');
        }

        return $this->categoryRepository->deleteCategory($categoryId);
    }
}
