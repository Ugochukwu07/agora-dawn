<?php

namespace Tests\Feature;

use App\Livewire\ProductBrowser;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ProductBrowserComponentTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_filters_by_search(): void
    {
        $match = Product::factory()->create(['name' => 'Wireless Mouse']);
        $other = Product::factory()->create(['name' => 'Office Chair']);

        Livewire::test(ProductBrowser::class)
            ->set('search', 'Mouse')
            ->assertSee($match->name)
            ->assertDontSee($other->name);
    }

    public function test_it_filters_by_category(): void
    {
        $categoryA = Category::factory()->create();
        $categoryB = Category::factory()->create();

        $productA = Product::factory()->for($categoryA)->create();
        $productB = Product::factory()->for($categoryB)->create();

        Livewire::test(ProductBrowser::class)
            ->set('category', $categoryA->slug)
            ->assertSee($productA->name)
            ->assertDontSee($productB->name);
    }

    public function test_it_filters_by_price_range(): void
    {
        $cheap = Product::factory()->create(['name' => 'Cheap Item', 'price' => 10]);
        $expensive = Product::factory()->create(['name' => 'Expensive Item', 'price' => 900]);

        Livewire::test(ProductBrowser::class)
            ->set('minPrice', 500)
            ->assertSee($expensive->name)
            ->assertDontSee($cheap->name);
    }

    public function test_it_sorts_by_price_ascending(): void
    {
        $cheap = Product::factory()->create(['name' => 'Cheap Item', 'price' => 10]);
        $expensive = Product::factory()->create(['name' => 'Expensive Item', 'price' => 900]);

        $rendered = Livewire::test(ProductBrowser::class)
            ->set('sort', 'price_asc');

        $cheapPosition = strpos($rendered->html(), $cheap->name);
        $expensivePosition = strpos($rendered->html(), $expensive->name);

        $this->assertLessThan($expensivePosition, $cheapPosition);
    }

    public function test_clear_filters_resets_search_category_and_price_range(): void
    {
        $category = Category::factory()->create();

        Livewire::test(ProductBrowser::class)
            ->set('search', 'Mouse')
            ->set('category', $category->slug)
            ->set('minPrice', 10)
            ->set('maxPrice', 100)
            ->call('clearFilters')
            ->assertSet('search', '')
            ->assertSet('category', '')
            ->assertSet('minPrice', null)
            ->assertSet('maxPrice', null);
    }

    public function test_category_chip_can_be_removed_via_set(): void
    {
        $categoryA = Category::factory()->create();
        $categoryB = Category::factory()->create();

        $productA = Product::factory()->for($categoryA)->create();
        $productB = Product::factory()->for($categoryB)->create();

        Livewire::test(ProductBrowser::class)
            ->set('category', $categoryA->slug)
            ->assertDontSee($productB->name)
            ->call('$set', 'category', '')
            ->assertSet('category', '')
            ->assertSee($productA->name)
            ->assertSee($productB->name);
    }
}
