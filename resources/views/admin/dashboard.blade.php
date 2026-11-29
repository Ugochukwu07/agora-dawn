@extends('layouts.admin')

@section('content')
    <x-admin.page-header title="Dashboard" description="An overview of store performance." icon="chart-bar" />

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-admin.stat-card
            label="Total Revenue" icon="currency-dollar" color="accent"
            :value="number_format($totalRevenue, 2)"
            :trend="$revenueTrendPercentage"
        />
        <x-admin.stat-card
            label="Orders Needing Fulfillment" icon="truck" color="info"
            :value="$ordersNeedingFulfillment"
        />
        <x-admin.stat-card
            label="Low Stock Products" icon="cube" color="warning"
            :value="$lowStockCount"
        />
        <x-admin.stat-card
            label="Total Customers" icon="users" color="navy"
            :value="$totalCustomers"
        />
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-4">
        <x-admin.chart
            title="Revenue" subtitle="Paid orders over the last 14 days" class="lg:col-span-2"
            :options="[
                'chart' => ['type' => 'area', 'height' => 300, 'toolbar' => ['show' => false], 'fontFamily' => 'Inter, sans-serif'],
                'series' => [['name' => 'Revenue', 'data' => $revenueSeries['values']]],
                'xaxis' => ['categories' => $revenueSeries['labels'], 'labels' => ['style' => ['colors' => '#87939e']]],
                'yaxis' => ['labels' => ['style' => ['colors' => '#87939e']]],
                'colors' => ['#16c784'],
                'stroke' => ['curve' => 'smooth', 'width' => 2],
                'fill' => ['type' => 'gradient', 'gradient' => ['shadeIntensity' => 1, 'opacityFrom' => 0.35, 'opacityTo' => 0.02]],
                'dataLabels' => ['enabled' => false],
                'grid' => ['borderColor' => '#dce3e9'],
            ]"
        />

        <x-admin.chart
            title="Order Status" subtitle="All-time distribution"
            :options="[
                'chart' => ['type' => 'donut', 'height' => 300, 'fontFamily' => 'Inter, sans-serif'],
                'series' => $orderStatusBreakdown['values'],
                'labels' => $orderStatusBreakdown['labels'],
                'colors' => ['#16c784', '#2878c8', '#c9770f', '#7c5cd6', '#0e9f68', '#d64545', '#87939e'],
                'legend' => ['position' => 'bottom', 'labels' => ['colors' => '#5b6875']],
                'dataLabels' => ['enabled' => false],
            ]"
        />

        <x-admin.chart
            title="Sales by Category" subtitle="Top 8 categories, paid revenue"
            :options="[
                'chart' => ['type' => 'pie', 'height' => 300, 'fontFamily' => 'Inter, sans-serif'],
                'series' => $categoryRevenueBreakdown['values'],
                'labels' => $categoryRevenueBreakdown['labels'],
                'colors' => ['#16c784', '#2878c8', '#c9770f', '#7c5cd6', '#0e9f68', '#d64545', '#eab308', '#ec4899', '#87939e'],
                'legend' => ['position' => 'bottom', 'labels' => ['colors' => '#5b6875']],
                'dataLabels' => ['enabled' => false],
            ]"
        />
    </div>

    <div class="mt-6 overflow-x-auto rounded-card border border-border bg-surface shadow-subtle">
        <div class="flex items-center justify-between border-b border-border px-4 py-3">
            <h2 class="text-body font-bold text-ink">Recent Orders</h2>
            <a href="{{ route('admin.orders.index') }}" class="text-body-sm font-semibold text-accent-dark hover:underline">View all</a>
        </div>

        <table class="w-full min-w-[720px] text-left text-body-sm whitespace-nowrap">
            <thead>
                <tr class="border-b border-border text-ink-muted">
                    <th class="px-4 py-3 font-semibold tracking-label uppercase">Order #</th>
                    <th class="px-4 py-3 font-semibold tracking-label uppercase">Customer</th>
                    <th class="px-4 py-3 font-semibold tracking-label uppercase">Status</th>
                    <th class="px-4 py-3 font-semibold tracking-label uppercase">Total</th>
                    <th class="px-4 py-3 font-semibold tracking-label uppercase">Placed</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($recentOrders as $order)
                    <tr class="h-16 border-b border-border last:border-b-0 hover:bg-bg">
                        <td class="px-4 py-2 font-medium text-ink">{{ $order->order_number }}</td>
                        <td class="px-4 py-2 text-ink-secondary">
                            <div class="flex items-center gap-2.5">
                                <x-admin.avatar :name="$order->customer_name" size="sm" />
                                <div class="min-w-0">
                                    <p class="truncate text-ink">{{ $order->customer_name }}</p>
                                    <p class="truncate text-caption text-ink-muted">{{ $order->customer_email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-2">
                            <x-badge :variant="$order->statusBadgeVariant()">{{ str($order->status->value)->headline() }}</x-badge>
                        </td>
                        <td class="px-4 py-2 font-semibold text-ink">{{ number_format($order->total, 2) }}</td>
                        <td class="px-4 py-2 text-ink-secondary">{{ $order->placed_at?->format('d M Y') }}</td>
                        <td class="px-4 py-2 text-right">
                            <a href="{{ route('admin.orders.show', $order) }}" class="inline-flex items-center gap-1 font-semibold text-ink-secondary hover:text-navy">
                                <x-icon name="eye" class="h-4 w-4" />
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-6 text-center text-ink-muted">No orders found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
