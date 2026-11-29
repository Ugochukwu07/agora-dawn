<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductBrowsingTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_sees_only_active_products(): void
    {
        $active = Product::factory()->create(['name' => 'Active Product', 'is_active' => true]);
        $inactive = Product::factory()->create(['name' => 'Inactive Product', 'is_active' => false]);

        $this->get('/products')
            ->assertSee($active->name)
            ->assertDontSee($inactive->name);
    }

    public function test_search_filters_by_name(): void
    {
        $match = Product::factory()->create(['name' => 'Wireless Keyboard']);
        $other = Product::factory()->create(['name' => 'Desk Lamp']);

        $this->get('/products?search=Keyboard')
            ->assertSee($match->name)
            ->assertDontSee($other->name);
    }

    public function test_category_filters_by_slug(): void
    {
        $categoryA = Category::factory()->create();
        $categoryB = Category::factory()->create();

        $productA = Product::factory()->for($categoryA)->create();
        $productB = Product::factory()->for($categoryB)->create();

        $this->get("/products?category={$categoryA->slug}")
            ->assertSee($productA->name)
            ->assertDontSee($productB->name);
    }

    public function test_price_range_filters_products(): void
    {
        $cheap = Product::factory()->create(['name' => 'Cheap Item', 'price' => 10]);
        $expensive = Product::factory()->create(['name' => 'Expensive Item', 'price' => 900]);

        $this->get('/products?minPrice=500')
            ->assertSee($expensive->name)
            ->assertDontSee($cheap->name);
    }

    public function test_pagination_appears_when_more_than_a_page_of_products_exist(): void
    {
        Product::factory()->count(13)->create();

        $this->get('/products')->assertSee('Next');
    }
}
