@extends('layouts.admin')

@section('content')
    <h1 class="mb-6 text-h3 font-bold tracking-heading text-ink">{{ $customer->name }}</h1>

    @if (session('status'))
        <p class="mb-4 text-body-sm font-semibold text-success">{{ session('status') }}</p>
    @endif

    @error('role')
        <p class="mb-4 text-body-sm font-semibold text-danger">{{ $message }}</p>
    @enderror

    <div class="mb-6 rounded-card border border-border bg-surface p-6 shadow-subtle">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-body-sm text-ink-secondary">{{ $customer->email }}</p>
                <p class="mt-1 text-caption text-ink-muted">Joined {{ $customer->created_at->format('d M Y') }}</p>
                <div class="mt-2 space-x-2">
                    @foreach ($customer->roles as $roleName)
                        <x-badge :variant="$roleName->name === 'admin' ? 'info' : 'success'">{{ str($roleName->name)->headline() }}</x-badge>
                    @endforeach
                </div>
            </div>

            @unless ($customer->is(auth()->user()))
                <form method="POST" action="{{ route('admin.customers.toggle-admin', $customer) }}">
                    @csrf
                    @method('PUT')
                    <x-button type="submit" variant="dark">
                        {{ $customer->hasRole('admin') ? 'Remove Admin' : 'Make Admin' }}
                    </x-button>
                </form>
            @endunless
        </div>
    </div>

    <h2 class="mb-4 text-h4 font-bold tracking-heading text-ink">Addresses</h2>

    @if ($customer->addresses->isEmpty())
        <p class="mb-6 text-body-sm text-ink-muted">No saved addresses.</p>
    @else
        <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
            @foreach ($customer->addresses as $address)
                <div class="rounded-card border border-border bg-surface p-4 shadow-subtle">
                    <p class="font-semibold text-ink">{{ $address->fullName() }}</p>
                    <p class="text-body-sm text-ink-secondary">{{ $address->phone }}</p>
                    <p class="text-body-sm text-ink-secondary">{{ $address->address_line_1 }}</p>
                    @if ($address->address_line_2)
                        <p class="text-body-sm text-ink-secondary">{{ $address->address_line_2 }}</p>
                    @endif
                    <p class="text-body-sm text-ink-secondary">{{ $address->city }}, {{ $address->state }}, {{ $address->country }}</p>
                </div>
            @endforeach
        </div>
    @endif

    <h2 class="mb-4 text-h4 font-bold tracking-heading text-ink">Order History</h2>

    <div class="overflow-x-auto rounded-card border border-border bg-surface shadow-subtle">
        <table class="w-full min-w-[720px] text-left text-body-sm whitespace-nowrap">
            <thead>
                <tr class="border-b border-border text-ink-muted">
                    <th class="px-4 py-3 font-semibold tracking-label uppercase">Order #</th>
                    <th class="px-4 py-3 font-semibold tracking-label uppercase">Status</th>
                    <th class="px-4 py-3 font-semibold tracking-label uppercase">Total</th>
                    <th class="px-4 py-3 font-semibold tracking-label uppercase">Placed</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr class="h-16 border-b border-border last:border-b-0 hover:bg-bg">
                        <td class="px-4 py-2 font-medium text-ink">{{ $order->order_number }}</td>
                        <td class="px-4 py-2">
                            <x-badge :variant="$order->statusBadgeVariant()">{{ str($order->status->value)->headline() }}</x-badge>
                        </td>
                        <td class="px-4 py-2 text-ink-secondary">{{ number_format($order->total, 2) }}</td>
                        <td class="px-4 py-2 text-ink-secondary">{{ $order->placed_at?->format('d M Y') }}</td>
                        <td class="px-4 py-2 text-right">
                            <a href="{{ route('admin.orders.show', $order) }}" class="font-semibold text-ink-secondary hover:text-navy">View</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-ink-muted">No orders yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $orders->links() }}
    </div>
@endsection
