<?php

namespace Tests\Feature;

use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryShowPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_active_category_page_is_visible(): void
    {
        $category = Category::factory()->create(['is_active' => true]);

        $this->get("/categories/{$category->slug}")->assertOk()->assertSee($category->name);
    }

    public function test_inactive_category_page_404s(): void
    {
        $category = Category::factory()->create(['is_active' => false]);

        $this->get("/categories/{$category->slug}")->assertNotFound();
    }
}
