<?php

namespace App\Repositories;

use App\Interfaces\CategoryRepositoryInterface;
use App\Models\Category;

class CategoryRepository implements CategoryRepositoryInterface
{

    public function getAllCategories()
    {
        return Category::with('company')->orderBy('name', 'desc')->get();
    }

    public function getCategoriesByCompany($data)
    {
        $companyId = $data->company_id;

        return Category::where('company_id', $companyId)->get();
    }

    public function createCategory($request, $user): Category
    {
        $data = $request->validated();
        $data['company_id'] = $user->company_id;
        return Category::create($data);
    }

    public function updateCategory($categoryId, $data): ?Category
    {

        if (!$this->isCategoryOwnedByUser(Category::find($categoryId), $data->user()) && !in_array($data->user()->role, [1, 2])) {
            throw new \Exception('Category not owned by user.');
        }

        $category = Category::find($categoryId);
        if ($category) {
            $category->update($data);
            return $category;
        }

        return null;
    }

    private function isCategoryOwnedByUser(Category $category, $user): bool
    {
        return $category->company_id === $user->company_id;
    }

    public function deleteCategory($categoryId)
    {
        $category = Category::find($categoryId);
        if ($category) {
            $category->delete();
        }
    }
}
