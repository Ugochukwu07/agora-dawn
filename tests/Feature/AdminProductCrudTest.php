<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminProductCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleSeeder::class);

        $this->admin = User::factory()->create();
        $this->admin->assignRole('admin');
    }

    public function test_admin_can_view_the_create_product_form(): void
    {
        $this->actingAs($this->admin)->get(route('admin.products.create'))->assertOk();
    }

    public function test_admin_layout_loads_alpine_via_livewire_assets(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.dashboard'));

        $response->assertOk();
        $this->assertStringContainsString('livewire', $response->getContent());
    }

    public function test_admin_can_view_the_edit_product_form(): void
    {
        $product = Product::factory()->create();

        $this->actingAs($this->admin)->get(route('admin.products.edit', $product))->assertOk();
    }

    public function test_admin_can_create_a_product_with_images(): void
    {
        Storage::fake('public');

        $category = Category::factory()->create();

        $this->actingAs($this->admin)->post(route('admin.products.store'), [
            'category_id' => $category->id,
            'name' => 'iPhone 15 Pro',
            'sku' => 'IP15PRO',
            'price' => 1500000,
            'compare_at_price' => 1650000,
            'stock_quantity' => 10,
            'is_active' => '1',
            'images' => [
                UploadedFile::fake()->image('front.jpg'),
                UploadedFile::fake()->image('back.jpg'),
            ],
        ])->assertRedirect(route('admin.products.index'));

        $product = Product::where('sku', 'IP15PRO')->firstOrFail();

        $this->assertSame('iphone-15-pro', $product->slug);
        $this->assertCount(2, $product->images);
        Storage::disk('public')->assertExists($product->images->first()->path);
    }

    public function test_admin_can_update_a_product(): void
    {
        $product = Product::factory()->create(['name' => 'Old Name', 'price' => 100]);

        $this->actingAs($this->admin)->put(route('admin.products.update', $product), [
            'category_id' => $product->category_id,
            'name' => 'New Name',
            'sku' => $product->sku,
            'price' => 200,
            'stock_quantity' => $product->stock_quantity,
            'is_active' => '1',
        ])->assertRedirect(route('admin.products.index'));

        $product->refresh();

        $this->assertSame('New Name', $product->name);
        $this->assertEquals(200, $product->price);
    }

    public function test_admin_can_soft_delete_a_product(): void
    {
        $product = Product::factory()->create();

        $this->actingAs($this->admin)
            ->delete(route('admin.products.destroy', $product))
            ->assertRedirect(route('admin.products.index'));

        $this->assertSoftDeleted($product);
    }

    public function test_admin_can_generate_a_unique_sku(): void
    {
        $response = $this->actingAs($this->admin)
            ->getJson(route('admin.products.generate-sku'))
            ->assertOk()
            ->assertJsonStructure(['sku']);

        $sku = $response->json('sku');

        $this->assertMatchesRegularExpression('/^SKU-[A-Z0-9]{8}$/', $sku);
        $this->assertDatabaseMissing('products', ['sku' => $sku]);
    }

    public function test_generated_skus_do_not_collide_with_existing_ones(): void
    {
        Product::factory()->create(['sku' => 'SKU-AAAAAAAA']);

        $sku = $this->actingAs($this->admin)
            ->getJson(route('admin.products.generate-sku'))
            ->json('sku');

        $this->assertNotSame('SKU-AAAAAAAA', $sku);
    }

    public function test_customer_cannot_generate_a_sku(): void
    {
        $customer = User::factory()->create();
        $customer->assignRole('customer');

        $this->actingAs($customer)
            ->getJson(route('admin.products.generate-sku'))
            ->assertForbidden();
    }

    public function test_compare_at_price_must_be_greater_than_price(): void
    {
        $category = Category::factory()->create();

        $this->actingAs($this->admin)->post(route('admin.products.store'), [
            'category_id' => $category->id,
            'name' => 'Test Product',
            'sku' => 'TEST-1',
            'price' => 100,
            'compare_at_price' => 50,
            'stock_quantity' => 5,
        ])->assertSessionHasErrors('compare_at_price');
    }
}
