<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\DigitalAccessLog;
use App\Models\DigitalAsset;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class DigitalAssetDownloadTest extends TestCase
{
    use RefreshDatabase;

    private function paidOrderFor(Product $product, ?User $user): Order
    {
        $order = Order::factory()->create([
            'user_id' => $user?->id,
            'payment_status' => PaymentStatus::Paid,
        ]);

        $order->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'sku' => $product->sku,
            'quantity' => 1,
            'unit_price' => $product->price,
            'subtotal' => $product->price,
        ]);

        return $order;
    }

    public function test_owner_can_download_a_paid_digital_asset(): void
    {
        Storage::fake(DigitalAsset::DISK);

        $user = User::factory()->create();
        $product = Product::factory()->digital()->create();
        $asset = DigitalAsset::factory()->for($product)->create();
        $order = $this->paidOrderFor($product, $user);

        $response = $this->actingAs($user)->get($asset->signedUrlFor($order));

        $response->assertOk();
        $this->assertStringContainsString('attachment', $response->headers->get('content-disposition'));
    }

    public function test_visiting_a_download_link_without_a_valid_signature_is_forbidden(): void
    {
        Storage::fake(DigitalAsset::DISK);

        $user = User::factory()->create();
        $product = Product::factory()->digital()->create();
        $asset = DigitalAsset::factory()->for($product)->create();
        $order = $this->paidOrderFor($product, $user);

        $this->actingAs($user)
            ->get(route('orders.digital-assets.show', ['order' => $order->order_number, 'digitalAsset' => $asset->id]))
            ->assertForbidden();
    }

    public function test_download_link_stops_working_after_it_expires(): void
    {
        Storage::fake(DigitalAsset::DISK);

        $user = User::factory()->create();
        $product = Product::factory()->digital()->create();
        $asset = DigitalAsset::factory()->for($product)->create();
        $order = $this->paidOrderFor($product, $user);

        $expiredUrl = URL::temporarySignedRoute(
            'orders.digital-assets.show',
            now()->subMinute(),
            ['order' => $order->order_number, 'digitalAsset' => $asset->id],
        );

        $this->actingAs($user)->get($expiredUrl)->assertForbidden();
    }

    public function test_read_online_asset_renders_a_reader_page_with_a_stream_link(): void
    {
        Storage::fake(DigitalAsset::DISK);

        $user = User::factory()->create();
        $product = Product::factory()->digital()->create();
        $asset = DigitalAsset::factory()->readOnline()->for($product)->create();
        $order = $this->paidOrderFor($product, $user);

        $response = $this->actingAs($user)->get($asset->signedUrlFor($order));

        $response->assertOk();
        $response->assertViewIs('orders.digital-assets.read');
        $response->assertSee($asset->original_filename);
    }

    public function test_stream_endpoint_serves_the_file_inline(): void
    {
        Storage::fake(DigitalAsset::DISK);

        $user = User::factory()->create();
        $product = Product::factory()->digital()->create();
        $asset = DigitalAsset::factory()->readOnline()->for($product)->create();
        $order = $this->paidOrderFor($product, $user);

        $streamUrl = URL::temporarySignedRoute(
            'orders.digital-assets.stream',
            now()->addMinutes(30),
            ['order' => $order->order_number, 'digitalAsset' => $asset->id],
        );

        $response = $this->actingAs($user)->get($streamUrl);

        $response->assertOk();
        $this->assertStringContainsString('inline', $response->headers->get('content-disposition'));
    }

    public function test_download_is_forbidden_before_payment_is_confirmed(): void
    {
        Storage::fake(DigitalAsset::DISK);

        $user = User::factory()->create();
        $product = Product::factory()->digital()->create();
        $asset = DigitalAsset::factory()->for($product)->create();

        $order = Order::factory()->create(['user_id' => $user->id, 'payment_status' => PaymentStatus::Pending]);
        $order->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'sku' => $product->sku,
            'quantity' => 1,
            'unit_price' => $product->price,
            'subtotal' => $product->price,
        ]);

        $this->actingAs($user)
            ->get($asset->signedUrlFor($order))
            ->assertForbidden();
    }

    public function test_download_is_forbidden_after_the_order_is_refunded(): void
    {
        Storage::fake(DigitalAsset::DISK);

        $user = User::factory()->create();
        $product = Product::factory()->digital()->create();
        $asset = DigitalAsset::factory()->for($product)->create();
        $order = $this->paidOrderFor($product, $user);
        $order->update(['status' => OrderStatus::Refunded]);

        $this->actingAs($user)
            ->get($asset->signedUrlFor($order))
            ->assertForbidden();
    }

    public function test_another_user_cannot_download_someone_elses_digital_asset(): void
    {
        Storage::fake(DigitalAsset::DISK);

        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $product = Product::factory()->digital()->create();
        $asset = DigitalAsset::factory()->for($product)->create();
        $order = $this->paidOrderFor($product, $owner);

        $this->actingAs($intruder)
            ->get($asset->signedUrlFor($order))
            ->assertForbidden();
    }

    public function test_asset_not_belonging_to_the_order_returns_not_found(): void
    {
        Storage::fake(DigitalAsset::DISK);

        $user = User::factory()->create();
        $product = Product::factory()->digital()->create();
        $unrelatedProduct = Product::factory()->digital()->create();
        $foreignAsset = DigitalAsset::factory()->for($unrelatedProduct)->create();
        $order = $this->paidOrderFor($product, $user);

        $this->actingAs($user)
            ->get($foreignAsset->signedUrlFor($order))
            ->assertNotFound();
    }

    public function test_a_successful_download_is_logged(): void
    {
        Storage::fake(DigitalAsset::DISK);

        $user = User::factory()->create();
        $product = Product::factory()->digital()->create();
        $asset = DigitalAsset::factory()->for($product)->create();
        $order = $this->paidOrderFor($product, $user);

        $this->actingAs($user)->get($asset->signedUrlFor($order));

        $this->assertDatabaseHas('digital_access_logs', [
            'order_id' => $order->id,
            'digital_asset_id' => $asset->id,
            'user_id' => $user->id,
        ]);
        $this->assertSame(1, DigitalAccessLog::count());
    }
}
