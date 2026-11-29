<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Exceptions\InvalidOrderTransitionException;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateOrderRequest;
use App\Models\Order;
use App\Services\OrderManagementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $orders = Order::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search');
                $query->where(function ($query) use ($search) {
                    $query->where('order_number', 'like', "%{$search}%")
                        ->orWhere('customer_name', 'like', "%{$search}%")
                        ->orWhere('customer_email', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.orders.index', [
            'orders' => $orders,
            'search' => $request->string('search')->toString(),
            'status' => $request->string('status')->toString(),
        ]);
    }

    public function show(Order $order): View
    {
        $order->load(['items', 'shipment', 'user']);

        return view('admin.orders.show', [
            'order' => $order,
            'allowedStatuses' => $order->status->allowedTransitions(),
        ]);
    }

    public function update(UpdateOrderRequest $request, Order $order, OrderManagementService $orderManagement): RedirectResponse
    {
        try {
            $orderManagement->updateStatus(
                $order,
                OrderStatus::from($request->validated('status')),
                $request->validated('carrier'),
                $request->validated('tracking_number'),
            );
        } catch (InvalidOrderTransitionException $e) {
            return back()->withErrors(['status' => $e->getMessage()]);
        }

        return redirect()->route('admin.orders.show', $order)->with('status', 'Order updated.');
    }
}
