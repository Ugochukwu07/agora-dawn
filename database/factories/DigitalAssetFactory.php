<?php

namespace Database\Factories;

use App\Enums\DigitalDeliveryMethod;
use App\Models\DigitalAsset;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * @extends Factory<DigitalAsset>
 */
class DigitalAssetFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $file = UploadedFile::fake()->create('sample.pdf', 100, 'application/pdf');

        return [
            'product_id' => Product::factory(),
            'delivery_method' => DigitalDeliveryMethod::Download,
            'path' => Storage::disk(DigitalAsset::DISK)->putFile('digital-assets', $file),
            'original_filename' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize(),
            'sort_order' => 0,
        ];
    }

    public function readOnline(): static
    {
        return $this->state(fn () => ['delivery_method' => DigitalDeliveryMethod::ReadOnline]);
    }
}
