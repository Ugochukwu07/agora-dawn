@extends('layouts.admin')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-h3 font-bold tracking-heading text-ink">Newsletter Campaigns</h1>
        <x-button :href="route('admin.newsletter-campaigns.create')" variant="dark">New Campaign</x-button>
    </div>

    @if (session('status'))
        <p class="mb-4 text-body-sm font-semibold text-success">{{ session('status') }}</p>
    @endif

    <div class="overflow-x-auto rounded-card border border-border bg-surface shadow-subtle">
        <table class="w-full min-w-[720px] text-left text-body-sm whitespace-nowrap">
            <thead>
                <tr class="border-b border-border text-ink-muted">
                    <th class="px-4 py-3 font-semibold tracking-label uppercase">Subject</th>
                    <th class="px-4 py-3 font-semibold tracking-label uppercase">Sent</th>
                    <th class="px-4 py-3 font-semibold tracking-label uppercase">Recipients</th>
                    <th class="px-4 py-3 font-semibold tracking-label uppercase">Sent By</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($campaigns as $campaign)
                    <tr class="h-16 border-b border-border last:border-b-0 hover:bg-bg">
                        <td class="px-4 py-2 font-medium text-ink">{{ $campaign->subject }}</td>
                        <td class="px-4 py-2 text-ink-secondary">{{ $campaign->sent_at->format('d M Y g:ia') }}</td>
                        <td class="px-4 py-2 text-ink-secondary">{{ $campaign->recipients_count }}</td>
                        <td class="px-4 py-2 text-ink-secondary">{{ $campaign->sentBy?->name ?? '—' }}</td>
                        <td class="px-4 py-2 text-right">
                            <a href="{{ route('admin.newsletter-campaigns.show', $campaign) }}" class="font-semibold text-ink-secondary hover:text-navy">View</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-ink-muted">No campaigns sent yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $campaigns->links() }}
    </div>
@endsection
