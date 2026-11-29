<?php

namespace Tests\Feature;

use App\Enums\DigitalDeliveryMethod;
use App\Enums\ProductType;
use App\Models\Category;
use App\Models\DigitalAsset;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminDigitalProductTest extends TestCase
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

    public function test_admin_can_create_a_digital_product_with_download_and_read_online_files(): void
    {
        Storage::fake(DigitalAsset::DISK);

        $category = Category::factory()->create();

        $this->actingAs($this->admin)->post(route('admin.products.store'), [
            'category_id' => $category->id,
            'name' => 'The Great Novel',
            'sku' => 'BOOK-1',
            'type' => 'digital',
            'price' => 25,
            'is_active' => '1',
            'digital_downloads' => [UploadedFile::fake()->create('book.pdf', 500, 'application/pdf')],
            'digital_reads' => [UploadedFile::fake()->create('sample-chapter.pdf', 200, 'application/pdf')],
        ])->assertRedirect(route('admin.products.index'));

        $product = Product::where('sku', 'BOOK-1')->firstOrFail();

        $this->assertTrue($product->isDigital());
        $this->assertSame(0, $product->stock_quantity);
        $this->assertCount(2, $product->digitalAssets);

        $download = $product->digitalAssets->firstWhere('delivery_method', DigitalDeliveryMethod::Download);
        $readOnline = $product->digitalAssets->firstWhere('delivery_method', DigitalDeliveryMethod::ReadOnline);

        $this->assertSame('book.pdf', $download->original_filename);
        $this->assertSame('sample-chapter.pdf', $readOnline->original_filename);
        Storage::disk(DigitalAsset::DISK)->assertExists($download->path);
        Storage::disk(DigitalAsset::DISK)->assertExists($readOnline->path);
    }

    public function test_admin_can_remove_a_digital_asset_on_update(): void
    {
        Storage::fake(DigitalAsset::DISK);

        $product = Product::factory()->digital()->create();
        $asset = DigitalAsset::factory()->for($product)->create();

        $this->actingAs($this->admin)->put(route('admin.products.update', $product), [
            'category_id' => $product->category_id,
            'name' => $product->name,
            'sku' => $product->sku,
            'type' => 'digital',
            'price' => $product->price,
            'is_active' => '1',
            'remove_digital_assets' => [$asset->id],
        ])->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseMissing('digital_assets', ['id' => $asset->id]);
        Storage::disk(DigitalAsset::DISK)->assertMissing($asset->path);
    }

    public function test_physical_products_still_require_stock_quantity(): void
    {
        $category = Category::factory()->create();

        $this->actingAs($this->admin)->post(route('admin.products.store'), [
            'category_id' => $category->id,
            'name' => 'Physical Widget',
            'sku' => 'WID-1',
            'type' => ProductType::Physical->value,
            'price' => 10,
        ])->assertSessionHasErrors('stock_quantity');
    }
}
