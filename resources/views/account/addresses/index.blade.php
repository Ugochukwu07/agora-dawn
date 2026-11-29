@extends('layouts.app')

@section('content')
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-h3 font-bold tracking-heading text-ink">Your Addresses</h1>
        <x-button :href="route('account.addresses.create')" variant="dark">New Address</x-button>
    </div>

    @if ($addresses->isEmpty())
        <p class="text-body-sm text-ink-muted">You haven't saved any addresses yet.</p>
    @else
        <div class="overflow-hidden rounded-card border border-border bg-surface shadow-subtle">
            <table class="w-full text-left text-body-sm">
                <thead>
                    <tr class="border-b border-border text-ink-muted">
                        <th class="px-4 py-3 font-semibold tracking-label uppercase">Label</th>
                        <th class="px-4 py-3 font-semibold tracking-label uppercase">Address</th>
                        <th class="px-4 py-3 font-semibold tracking-label uppercase">Default</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($addresses as $address)
                        <tr class="h-16 border-b border-border last:border-b-0 hover:bg-bg">
                            <td class="px-4 py-2 font-medium text-ink">{{ $address->label ?: '—' }}</td>
                            <td class="px-4 py-2 text-ink-secondary">{{ $address->address_line_1 }}, {{ $address->city }}</td>
                            <td class="px-4 py-2">
                                @if ($address->is_default)
                                    <x-badge variant="success">Default</x-badge>
                                @endif
                            </td>
                            <td class="px-4 py-2 text-right">
                                <a href="{{ route('account.addresses.edit', $address) }}" class="font-semibold text-ink-secondary hover:text-navy">Edit</a>
                                <form method="POST" action="{{ route('account.addresses.destroy', $address) }}" class="ml-3 inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-semibold text-danger hover:text-danger/80">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
