<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Services\AuthService;
use App\Services\CategoryService;
use App\Services\ProductService;

class ProductController extends Controller
{
    public function __construct(
        private ProductService $productService,
        private AuthService $authService,
        private CategoryService $categoryService
    ) {}

    public function index()
    {
        if (!$this->authService->isAuthenticated()) {
            return redirect()->route('login')->with('error', 'Please login to access this page.');
        }

        if ($this->authService->isAdmin()) {
            $products = $this->productService->getAllProducts();
            return view('admin.product.index', compact('products'));
        } else {
            $products = $this->productService->getProductsByCompany($this->authService->getAuthenticatedUser()->company_id);
            return view('admin.product.index', compact('products'));
        }

        return view('admin.product.index');
    }

    public function create()
    {
        if (!$this->authService->isAuthenticated()) {
            return redirect()->route('login')->with('error', 'Please login to access this page.');
        }

        if ($this->authService->isAdmin()) {
            $categories = $this->categoryService->getAllCategories($this->authService);
        } else {
            $categories = $this->categoryService->getCategoriesByCompany($this->authService);
        }

        if (!$categories) {
            return redirect()->route('category.index')->with('error', 'Category not found.');
        }

        return view('admin.product.create', compact('categories'));
    }

    public function store(StoreProductRequest $request)
    {
        try {
            $this->productService->createProduct($request);
            return redirect()->route('products.index')->with('success', 'Product created successfully.');
        } catch (\Throwable $th) {
            return redirect()->route('products.index')->with('error', 'Failed to create product.' . $th->getMessage());
        }
    }

    public function edit($id)
    {
        if (!$this->authService->isAuthenticated()) {
            return redirect()->route('login')->with('error', 'Please login to access this page.');
        }

        $product = $this->productService->getProductById($id);

        if ($this->authService->isAdmin()) {
            $categories = $this->categoryService->getAllCategories($this->authService);
        } else {
            $categories = $this->categoryService->getCategoriesByCompany($this->authService);
        }

        if (!$product) {
            return redirect()->route('products.index')->with('error', 'Product not found.');
        }

        return view('admin.product.edit', compact('product', 'categories'));
    }

    public function update(StoreProductRequest $request, $id)
    {
        if (!$this->authService->isAuthenticated()) {
            return redirect()->route('login')->with('error', 'Please login to access this page.');
        }

        try {
            $this->productService->updateProduct($request, $id);
            return redirect()->route('products.index')->with('success', 'Product updated successfully.');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Failed to update product.' . $th->getMessage());
        }
    }

    public function destroy($id)
    {
        if (!$this->authService->isAuthenticated()) {
            return redirect()->route('login')->with('error', 'Please login to access this page.');
        }

        try {
            $this->productService->deleteProduct($id);
            return redirect()->route('products.index')->with('success', 'Product deleted successfully.');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Failed to delete product.' . $th->getMessage());
        }
    }
}
