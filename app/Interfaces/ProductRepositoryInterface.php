<?php

namespace App\Interfaces;

use App\Models\Product;

interface ProductRepositoryInterface
{
    public function getAllProducts();

    public function getProductsByCompany($companyId);

    public function getProductById($id): ?Product;

    public function isDuplicateProduct($companyId, $name);

    public function createProduct($request): ?Product;

    public function updateProduct($request, $id);

    public function deleteProduct($id);

    public function syncProductCategories($product, array $categoryIds);
}
