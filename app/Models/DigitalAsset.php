<?php

namespace App\Models;

use App\Enums\DigitalDeliveryMethod;
use Database\Factories\DigitalAssetFactory;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;

#[Fillable(['product_id', 'delivery_method', 'path', 'original_filename', 'mime_type', 'size', 'sort_order'])]
class DigitalAsset extends Model
{
    /** @use HasFactory<DigitalAssetFactory> */
    use HasFactory;

    public const DISK = 'local';

    protected function casts(): array
    {
        return [
            'delivery_method' => DigitalDeliveryMethod::class,
            'size' => 'integer',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function accessLogs(): HasMany
    {
        return $this->hasMany(DigitalAccessLog::class);
    }

    public function disk(): Filesystem
    {
        return Storage::disk(self::DISK);
    }

    public function signedUrlFor(Order $order, int $minutes = 30): string
    {
        return URL::temporarySignedRoute(
            'orders.digital-assets.show',
            now()->addMinutes($minutes),
            ['order' => $order->order_number, 'digitalAsset' => $this->id],
        );
    }

    public function humanSize(): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $size = (float) $this->size;

        foreach ($units as $unit) {
            if ($size < 1024 || $unit === end($units)) {
                return round($size, 1).' '.$unit;
            }

            $size /= 1024;
        }

        return $size.' B';
    }
}
