<?php

namespace App\Models;

use App\Enums\ProductType;
use App\Models\Concerns\HasSlug;
use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

#[Fillable([
    'category_id',
    'name',
    'slug',
    'sku',
    'description',
    'type',
    'price',
    'compare_at_price',
    'stock_quantity',
    'is_active',
    'is_featured',
])]
class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory, HasSlug, SoftDeletes;

    protected function casts(): array
    {
        return [
            'type' => ProductType::class,
            'price' => 'decimal:2',
            'compare_at_price' => 'decimal:2',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saved(fn () => static::forgetCachedListings());
        static::deleted(fn () => static::forgetCachedListings());
    }

    protected static function forgetCachedListings(): void
    {
        Cache::forget('homepage.featured_products');
        Cache::forget('sitemap.xml');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function digitalAssets(): HasMany
    {
        return $this->hasMany(DigitalAsset::class)->orderBy('sort_order');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function isDigital(): bool
    {
        return $this->type === ProductType::Digital;
    }

    public function primaryImageUrl(): ?string
    {
        return $this->images->first()?->url();
    }

    public static function generateUniqueSku(): string
    {
        do {
            $candidate = 'SKU-'.Str::upper(Str::random(8));
        } while (static::query()->where('sku', $candidate)->exists());

        return $candidate;
    }
}
