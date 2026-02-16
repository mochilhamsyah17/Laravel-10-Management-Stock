<?php

namespace App\Services;

use App\Models\Product;
use App\Repositories\ProductRepository;

class ProductService
{
    public function __construct(
        private ProductRepository $repository,
    ) {}
    public function getAllProducts()
    {
        return $this->repository->getAllProducts();
    }

    public function getProductsByCompany($companyId)
    {
        return $this->repository->getProductsByCompany($companyId);
    }

    public function getProductById($id)
    {
        return $this->repository->getProductById($id);
    }

    public function createProduct($request)
    {
        return $this->repository->createProduct($request);
    }

    public function updateProduct($request, $id)
    {
        return $this->repository->updateProduct($request, $id);
    }

    public function deleteProduct($id)
    {
        return $this->repository->deleteProduct($id);
    }

    public function updateProductCategories(Product $product, array $categoryIds)
    {
        return $this->repository->syncProductCategories($product, $categoryIds);
    }
}
