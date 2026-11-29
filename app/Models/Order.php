<?php

namespace App\Models;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use Database\Factories\OrderFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

#[Fillable([
    'user_id',
    'order_number',
    'status',
    'payment_status',
    'payment_gateway',
    'subtotal',
    'shipping_fee',
    'discount',
    'tax',
    'total',
    'currency',
    'customer_name',
    'customer_email',
    'customer_phone',
    'shipping_address',
    'terms_accepted_at',
    'placed_at',
    'paid_at',
    'reserved_until',
])]
class Order extends Model
{
    /** @use HasFactory<OrderFactory> */
    use HasFactory, Notifiable;

    protected static function booted(): void
    {
        static::creating(function (Order $order) {
            if (empty($order->order_number)) {
                $order->order_number = static::generateUniqueOrderNumber();
            }
        });
    }

    protected static function generateUniqueOrderNumber(): string
    {
        do {
            $candidate = 'ORD-'.now()->format('Y').'-'.Str::upper(Str::random(8));
        } while (static::query()->where('order_number', $candidate)->exists());

        return $candidate;
    }

    public function routeNotificationForMail(): string
    {
        return $this->customer_email;
    }

    protected function casts(): array
    {
        return [
            'status' => OrderStatus::class,
            'payment_status' => PaymentStatus::class,
            'shipping_address' => 'array',
            'subtotal' => 'decimal:2',
            'shipping_fee' => 'decimal:2',
            'discount' => 'decimal:2',
            'tax' => 'decimal:2',
            'total' => 'decimal:2',
            'terms_accepted_at' => 'datetime',
            'placed_at' => 'datetime',
            'paid_at' => 'datetime',
            'reserved_until' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function shipment(): HasOne
    {
        return $this->hasOne(Shipment::class);
    }

    public function statusBadgeVariant(): string
    {
        return match ($this->status) {
            OrderStatus::Paid, OrderStatus::Delivered => 'success',
            OrderStatus::Cancelled, OrderStatus::Refunded => 'danger',
            OrderStatus::PendingPayment => 'warning',
            default => 'info',
        };
    }
}
