<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Faker\Factory;
use Illuminate\Database\Seeder;

class CatalogueSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (! class_exists(Factory::class) || Category::query()->exists()) {
            return;
        }

        Category::factory()
            ->count(8)
            ->create()
            ->each(function (Category $category) {
                Product::factory()
                    ->count(rand(3, 4))
                    ->for($category)
                    ->create();
            });
    }
}
