<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SitemapTest extends TestCase
{
    use RefreshDatabase;

    public function test_sitemap_lists_active_categories_and_products_only(): void
    {
        $activeCategory = Category::factory()->create(['is_active' => true]);
        $inactiveCategory = Category::factory()->create(['is_active' => false]);
        $activeProduct = Product::factory()->create(['is_active' => true, 'category_id' => $activeCategory->id]);
        $inactiveProduct = Product::factory()->create(['is_active' => false, 'category_id' => $activeCategory->id]);

        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $response->assertSee(route('categories.show', $activeCategory), false);
        $response->assertDontSee(route('categories.show', $inactiveCategory), false);
        $response->assertSee(route('products.show', $activeProduct->slug), false);
        $response->assertDontSee(route('products.show', $inactiveProduct->slug), false);
    }
}
