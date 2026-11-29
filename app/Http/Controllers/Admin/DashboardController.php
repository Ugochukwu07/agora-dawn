<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $lowStockThreshold = (int) Setting::get('inventory.low_stock_threshold', config('inventory.low_stock_threshold'));

        $totalRevenue = Order::where('payment_status', PaymentStatus::Paid)->sum('total');

        return view('admin.dashboard', [
            'totalRevenue' => $totalRevenue,
            'revenueTrendPercentage' => $this->revenueTrendPercentage(),
            'ordersNeedingFulfillment' => Order::whereIn('status', [OrderStatus::Paid, OrderStatus::Processing])->count(),
            'lowStockCount' => Product::active()->where('stock_quantity', '<=', $lowStockThreshold)->count(),
            'totalCustomers' => User::whereHas('roles', fn ($query) => $query->where('name', 'customer'))->count(),
            'recentOrders' => Order::latest()->take(10)->get(),
            'revenueSeries' => $this->dailyRevenueSeries(),
            'orderStatusBreakdown' => $this->orderStatusBreakdown(),
            'categoryRevenueBreakdown' => $this->categoryRevenueBreakdown(),
        ]);
    }

    /**
     * @return array{labels: array<int, string>, values: array<int, float>}
     */
    private function dailyRevenueSeries(): array
    {
        $days = collect(range(13, 0))->map(fn (int $offset) => Carbon::today()->subDays($offset));

        $totalsByDay = Order::where('payment_status', PaymentStatus::Paid)
            ->whereNotNull('paid_at')
            ->where('paid_at', '>=', Carbon::today()->subDays(13))
            ->selectRaw('DATE(paid_at) as day, SUM(total) as total')
            ->groupBy('day')
            ->pluck('total', 'day');

        return [
            'labels' => $days->map(fn (Carbon $day) => $day->format('M j'))->all(),
            'values' => $days->map(fn (Carbon $day) => (float) ($totalsByDay[$day->toDateString()] ?? 0))->all(),
        ];
    }

    private function revenueTrendPercentage(): ?float
    {
        $current = Order::where('payment_status', PaymentStatus::Paid)
            ->where('paid_at', '>=', Carbon::now()->subDays(30))
            ->sum('total');

        $previous = Order::where('payment_status', PaymentStatus::Paid)
            ->whereBetween('paid_at', [Carbon::now()->subDays(60), Carbon::now()->subDays(30)])
            ->sum('total');

        if ((float) $previous === 0.0) {
            return null;
        }

        return (($current - $previous) / $previous) * 100;
    }

    /**
     * @return array{labels: array<int, string>, values: array<int, int>}
     */
    private function orderStatusBreakdown(): array
    {
        $counts = Order::selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $statuses = collect(OrderStatus::cases())
            ->mapWithKeys(fn (OrderStatus $status) => [$status->value => (int) ($counts[$status->value] ?? 0)])
            ->filter();

        return [
            'labels' => $statuses->keys()->map(fn (string $status) => str($status)->headline())->all(),
            'values' => $statuses->values()->all(),
        ];
    }

    /**
     * Top 8 categories by paid revenue, with the remainder grouped into "Others".
     *
     * @return array{labels: array<int, string>, values: array<int, float>}
     */
    private function categoryRevenueBreakdown(): array
    {
        $totalsByCategory = OrderItem::query()
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.payment_status', PaymentStatus::Paid)
            ->selectRaw('categories.name as category, SUM(order_items.subtotal) as total')
            ->groupBy('categories.name')
            ->orderByDesc('total')
            ->pluck('total', 'category');

        $top = $totalsByCategory->take(8);
        $othersTotal = (float) $totalsByCategory->skip(8)->sum();

        $labels = $top->keys()->all();
        $values = $top->values()->map(fn ($total) => (float) $total)->all();

        if ($othersTotal > 0) {
            $labels[] = 'Others';
            $values[] = $othersTotal;
        }

        return ['labels' => $labels, 'values' => $values];
    }
}
