@extends('layouts.admin')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-h3 font-bold tracking-heading text-ink">Newsletter Subscribers</h1>
        <div class="flex items-center gap-4">
            <p class="text-body-sm text-ink-muted">{{ $subscribers->total() }} total</p>
            <x-button :href="route('admin.newsletter-campaigns.create')" variant="dark">New Campaign</x-button>
        </div>
    </div>

    @if (session('status'))
        <p class="mb-4 text-body-sm font-semibold text-success">{{ session('status') }}</p>
    @endif

    <form method="GET" action="{{ route('admin.newsletter-subscribers.index') }}" class="mb-4 flex items-end gap-4">
        <div class="w-64">
            <x-forms.input name="search" label="Search" value="{{ $search }}" placeholder="Email address" />
        </div>
        <x-button type="submit" variant="dark">Filter</x-button>
    </form>

    <div class="overflow-x-auto rounded-card border border-border bg-surface shadow-subtle">
        <table class="w-full min-w-[720px] text-left text-body-sm whitespace-nowrap">
            <thead>
                <tr class="border-b border-border text-ink-muted">
                    <th class="px-4 py-3 font-semibold tracking-label uppercase">Email</th>
                    <th class="px-4 py-3 font-semibold tracking-label uppercase">Subscribed</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($subscribers as $subscriber)
                    <tr class="h-16 border-b border-border last:border-b-0 hover:bg-bg">
                        <td class="px-4 py-2 font-medium text-ink">{{ $subscriber->email }}</td>
                        <td class="px-4 py-2 text-ink-secondary">{{ $subscriber->subscribed_at->format('d M Y') }}</td>
                        <td class="px-4 py-2 text-right">
                            <form method="POST" action="{{ route('admin.newsletter-subscribers.destroy', $subscriber) }}" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="font-semibold text-danger hover:text-danger/80">Remove</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-4 py-6 text-center text-ink-muted">No subscribers found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $subscribers->links() }}
    </div>
@endsection
