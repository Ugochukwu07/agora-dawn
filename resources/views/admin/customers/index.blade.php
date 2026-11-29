@extends('layouts.admin')

@section('content')
    <x-admin.page-header title="Customers" description="Accounts registered on the store." icon="users" />

    <form method="GET" action="{{ route('admin.customers.index') }}" class="mb-4 flex flex-wrap items-end gap-4">
        <div class="w-full sm:w-64">
            <x-forms.input name="search" label="Search" value="{{ $search }}" placeholder="Name or email" />
        </div>
        <div class="w-full sm:w-48">
            <x-forms.select name="role" label="Role">
                <option value="">All</option>
                <option value="admin" @selected($role === 'admin')>Admin</option>
                <option value="customer" @selected($role === 'customer')>Customer</option>
            </x-forms.select>
        </div>
        <x-button type="submit" variant="dark">Filter</x-button>
    </form>

    <div class="overflow-x-auto rounded-card border border-border bg-surface shadow-subtle">
        <table class="w-full min-w-[720px] text-left text-body-sm whitespace-nowrap">
            <thead>
                <tr class="border-b border-border text-ink-muted">
                    <th class="px-4 py-3 font-semibold tracking-label uppercase">Customer</th>
                    <th class="px-4 py-3 font-semibold tracking-label uppercase">Role</th>
                    <th class="px-4 py-3 font-semibold tracking-label uppercase">Orders</th>
                    <th class="px-4 py-3 font-semibold tracking-label uppercase">Joined</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($customers as $customer)
                    <tr class="h-16 border-b border-border last:border-b-0 hover:bg-bg">
                        <td class="px-4 py-2">
                            <div class="flex items-center gap-3">
                                <x-admin.avatar :name="$customer->name" size="sm" />
                                <div class="min-w-0">
                                    <p class="truncate font-medium text-ink">{{ $customer->name }}</p>
                                    <p class="truncate text-caption text-ink-muted">{{ $customer->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-2">
                            @foreach ($customer->roles as $roleName)
                                <x-badge :variant="$roleName->name === 'admin' ? 'info' : 'success'" dot>{{ str($roleName->name)->headline() }}</x-badge>
                            @endforeach
                        </td>
                        <td class="px-4 py-2 text-ink-secondary">{{ $customer->orders_count }}</td>
                        <td class="px-4 py-2 text-ink-secondary">{{ $customer->created_at->format('d M Y') }}</td>
                        <td class="px-4 py-2">
                            <x-admin.row-actions :view-route="route('admin.customers.show', $customer)" />
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-ink-muted">No customers found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $customers->links() }}
    </div>
@endsection
