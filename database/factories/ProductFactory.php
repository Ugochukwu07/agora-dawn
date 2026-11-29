<?php

namespace Database\Factories;

use App\Enums\ProductType;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $price = fake()->randomFloat(2, 5, 500);
        $name = fake()->unique()->words(3, true);

        return [
            'category_id' => Category::factory(),
            'name' => $name,
            'slug' => Str::slug($name),
            'sku' => fake()->unique()->bothify('SKU-#####'),
            'description' => fake()->paragraph(),
            'price' => $price,
            'compare_at_price' => fake()->boolean(30) ? fake()->randomFloat(2, $price + 1, $price + 100) : null,
            'stock_quantity' => fake()->numberBetween(0, 200),
            'is_active' => true,
            'is_featured' => fake()->boolean(15),
        ];
    }

    public function digital(): static
    {
        return $this->state(fn () => [
            'type' => ProductType::Digital,
            'stock_quantity' => 0,
        ]);
    }
}
