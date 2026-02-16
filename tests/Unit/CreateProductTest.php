<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\ProductService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Product;

class CreateProductTest extends TestCase
{
    use RefreshDatabase;

    private function createProductRequest()
    {
        return new class {
            public $company_id = 1;
            public $name = 'Sample Product';

            public function validated()
            {
                return [
                    'company_id' => $this->company_id,
                    'name' => $this->name,
                ];
            }
        };
    }

    public function test_create_product_success()
    {
        $service = app(ProductService::class);

        $result = $service->createProduct($this->createProductRequest());

        $this->assertTrue($result);

        $this->assertDatabaseHas('products', [
            'company_id' => 1,
            'name' => 'Sample Product',
        ]);
    }
}
