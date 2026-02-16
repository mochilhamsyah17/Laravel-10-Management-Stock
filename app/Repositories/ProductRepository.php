<?php

namespace App\Repositories;

use App\Interfaces\ProductRepositoryInterface;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class ProductRepository implements ProductRepositoryInterface
{
    public function getAllProducts()
    {
        return Product::with('company', 'categories')->get();
    }

    public function getProductsByCompany($companyId)
    {
        return Product::with('company', 'categories')->where('company_id', $companyId)->get();
    }

    public function getProductById($id): ?Product
    {
        return Product::find($id);
    }

    public function isDuplicateProduct($companyId, $name)
    {
        return Product::where('company_id', $companyId)
            ->where('name', $name)
            ->exists();
    }

    public function createProduct($request): ?Product
    {
        return DB::transaction(function () use ($request) {
            $product = Product::create($request->validated());

            if ($this->isDuplicateProduct(
                $request->company_id,
                $request->name,
                $product->id
            )) {
                throw new \DomainException('Produk sudah ada');
            }

            $product->categories()->sync($request->categories ?? []);

            return $product;
        });
    }

    public function updateProduct($request, $id): ?Product
    {
        return DB::transaction(function () use ($request, $id) {
            $product = Product::findOrFail($id);

            $product->update($request->validated());

            $product->categories()->sync($request->categories ?? []);

            return $product;
        });
    }


    public function deleteProduct($id)
    {
        $product = Product::find($id);
        if ($product) {
            $product->delete();
            return true;
        }
        return false;
    }

    public function syncProductCategories($product, array $categoryIds)
    {
        $product->categories()->sync($categoryIds);
    }
}
