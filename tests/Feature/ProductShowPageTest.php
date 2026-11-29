<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductShowPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_active_product_page_is_visible(): void
    {
        $product = Product::factory()->create(['is_active' => true]);

        $this->get("/products/{$product->slug}")->assertOk()->assertSee($product->name);
    }

    public function test_inactive_product_page_404s(): void
    {
        $product = Product::factory()->create(['is_active' => false]);

        $this->get("/products/{$product->slug}")->assertNotFound();
    }

    public function test_nonexistent_product_slug_404s(): void
    {
        $this->get('/products/does-not-exist')->assertNotFound();
    }
}
