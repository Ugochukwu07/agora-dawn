<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(): View
    {
        return view('account.orders.index', [
            'orders' => auth()->user()->orders()->latest()->paginate(10),
        ]);
    }

    public function show(Order $order): View
    {
        abort_unless(
            $order->user_id === null
                || $order->user_id === auth()->id()
                || (auth()->check() && auth()->user()->hasRole('admin')),
            403
        );

        return view('orders.show', ['order' => $order->load(['items.product.digitalAssets', 'shipment'])]);
    }
}
