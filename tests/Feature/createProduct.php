<?php

namespace Tests\Feature;

use App\Services\ProductService;
use GuzzleHttp\Promise\Create;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class createProduct extends TestCase
{
    /**
     * A basic feature test example.
     */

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
    public function test_create_product(ProductService $productService): void
    {
        $productService->createProduct($this->createProductRequest());
    }
}
