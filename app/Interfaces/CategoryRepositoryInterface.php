<?php

namespace App\Interfaces;

use App\Models\Category;

interface CategoryRepositoryInterface
{
    public function getAllCategories();

    public function createCategory($request, $user): ?Category;

    public function updateCategory($request, $id);

    public function deleteCategory($id);
}
