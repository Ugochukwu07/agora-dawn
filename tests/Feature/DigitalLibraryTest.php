<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\DigitalAsset;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DigitalLibraryTest extends TestCase
{
    use RefreshDatabase;

    private function attachPaidItem(Order $order, Product $product): void
    {
        $order->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'sku' => $product->sku,
            'quantity' => 1,
            'unit_price' => $product->price,
            'subtotal' => $product->price,
        ]);
    }

    public function test_user_sees_digital_products_from_their_paid_orders(): void
    {
        Storage::fake(DigitalAsset::DISK);

        $user = User::factory()->create();
        $product = Product::factory()->digital()->create(['name' => 'The Great Novel']);
        DigitalAsset::factory()->for($product)->create(['original_filename' => 'novel.pdf']);

        $order = Order::factory()->create(['user_id' => $user->id, 'payment_status' => PaymentStatus::Paid]);
        $this->attachPaidItem($order, $product);

        $this->actingAs($user)
            ->get(route('account.digital-library'))
            ->assertOk()
            ->assertSee('The Great Novel')
            ->assertSee('novel.pdf');
    }

    public function test_library_excludes_items_from_unpaid_orders(): void
    {
        Storage::fake(DigitalAsset::DISK);

        $user = User::factory()->create();
        $product = Product::factory()->digital()->create(['name' => 'Unpaid Course']);
        DigitalAsset::factory()->for($product)->create();

        $order = Order::factory()->create(['user_id' => $user->id, 'payment_status' => PaymentStatus::Pending]);
        $this->attachPaidItem($order, $product);

        $this->actingAs($user)
            ->get(route('account.digital-library'))
            ->assertOk()
            ->assertDontSee('Unpaid Course');
    }

    public function test_library_excludes_items_from_refunded_orders(): void
    {
        Storage::fake(DigitalAsset::DISK);

        $user = User::factory()->create();
        $product = Product::factory()->digital()->create(['name' => 'Refunded Course']);
        DigitalAsset::factory()->for($product)->create();

        $order = Order::factory()->create([
            'user_id' => $user->id,
            'payment_status' => PaymentStatus::Paid,
            'status' => OrderStatus::Refunded,
        ]);
        $this->attachPaidItem($order, $product);

        $this->actingAs($user)
            ->get(route('account.digital-library'))
            ->assertOk()
            ->assertDontSee('Refunded Course');
    }

    public function test_library_excludes_physical_products(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['name' => 'Physical Widget']);

        $order = Order::factory()->create(['user_id' => $user->id, 'payment_status' => PaymentStatus::Paid]);
        $this->attachPaidItem($order, $product);

        $this->actingAs($user)
            ->get(route('account.digital-library'))
            ->assertOk()
            ->assertDontSee('Physical Widget');
    }
}
