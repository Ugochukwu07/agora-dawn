<?php

namespace Database\Factories;

use App\Enums\ShipmentStatus;
use App\Models\Order;
use App\Models\Shipment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Shipment>
 */
class ShipmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'order_id' => Order::factory(),
            'carrier' => fake()->randomElement(['DHL', 'FedEx', 'UPS']),
            'tracking_number' => strtoupper(fake()->bothify('??########')),
            'status' => ShipmentStatus::Shipped,
            'shipped_at' => now(),
        ];
    }
}
