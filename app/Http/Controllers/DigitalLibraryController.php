<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\ProductType;
use App\Models\OrderItem;
use Illuminate\View\View;

class DigitalLibraryController extends Controller
{
    public function index(): View
    {
        $items = OrderItem::query()
            ->whereHas('order', function ($query) {
                $query->where('user_id', auth()->id())
                    ->where('payment_status', PaymentStatus::Paid)
                    ->whereNotIn('status', [OrderStatus::Cancelled, OrderStatus::Refunded]);
            })
            ->whereHas('product', fn ($query) => $query->where('type', ProductType::Digital))
            ->with(['order', 'product.digitalAssets'])
            ->get()
            ->filter(fn (OrderItem $item) => $item->product->digitalAssets->isNotEmpty())
            ->unique('product_id');

        return view('account.digital-library', ['items' => $items]);
    }
}
