<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Services\AuthService;
use App\Services\CategoryService;

class CategoryController extends Controller
{
    public function __construct(
        private AuthService $authService,
        private CategoryService $categoryService
    ) {}
    public function index()
    {
        if (! $this->authService->isAuthenticated()) {
            return redirect()->route('login')->with('error', 'Please login to access this page.');
        }

        if ($this->authService->isAdmin()) {
            $categories = $this->categoryService->getAllCategories($this->authService);
        } else {
            $categories = $this->categoryService->getCategoriesByCompany($this->authService);
        }
        return view('admin.category.index', compact('categories'));
    }

    public function create()
    {
        if (! $this->authService->isAuthenticated()) {
            return redirect()->route('login')->with('error', 'Please login to access this page.');
        }

        return view('admin.category.create');
    }

    public function store(
        StoreCategoryRequest $request
    ) {
        try {
            $this->categoryService->createCategory($request, $this->authService);

            return redirect()->route('category.index')->with('success', 'Category created successfully.');
        } catch (\Throwable $th) {
            //throw $th;
            return redirect()->back()->with('error', 'Failed to create category. ' . $th->getMessage());
        }
    }

    public function edit($id)
    {
        if (! $this->authService->isAuthenticated()) {
            return redirect()->route('login')->with('error', 'Please login to access this page.');
        }

        $categories = $this->categoryService->getCategoriesByCompany($this->authService);

        if (!$categories) {
            return redirect()->route('category.index')->with('error', 'Category not found.');
        }

        return view('admin.category.edit', compact('categories'));
    }

    public function update(
        StoreCategoryRequest $request,
        $id
    ) {
        if (! $this->authService->isAuthenticated()) {
            return redirect()->route('login')->with('error', 'Please login to access this page.');
        }

        try {
            $updatedCategory = $this->categoryService->updateCategory($id, $request->validated(), $this->authService);

            if (! $updatedCategory) {
                return redirect()->route('category.index')->with('error', 'Category not found.');
            }

            return redirect()->route('category.index')->with('success', 'Category updated successfully.');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Failed to update category. ' . $th->getMessage());
        }
    }

    public function destroy($id)
    {
        if (! $this->authService->isAuthenticated()) {
            return redirect()->route('login')->with('error', 'Please login to access this page.');
        }

        try {
            $this->categoryService->deleteCategory($id, $this->authService);

            return redirect()->route('category.index')->with('success', 'Category deleted successfully.');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Failed to delete category. ' . $th->getMessage());
        }
    }
}
