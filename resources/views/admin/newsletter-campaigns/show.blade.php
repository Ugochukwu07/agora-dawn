@extends('layouts.admin')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-h3 font-bold tracking-heading text-ink">{{ $campaign->subject }}</h1>
        <a href="{{ route('admin.newsletter-campaigns.index') }}" class="text-body-sm font-semibold text-ink-secondary hover:text-navy">Back to Campaigns</a>
    </div>

    <div class="mb-6 flex gap-8 text-body-sm text-ink-secondary">
        <span>Sent {{ $campaign->sent_at->format('F j, Y g:ia') }}</span>
        <span>{{ $campaign->recipients_count }} recipient(s)</span>
        <span>By {{ $campaign->sentBy?->name ?? '—' }}</span>
    </div>

    <div class="max-w-3xl space-y-4 rounded-card border border-border bg-surface p-6 text-body text-ink-secondary">
        @foreach (preg_split('/\n\s*\n/', trim($campaign->body)) as $paragraph)
            <p>{{ $paragraph }}</p>
        @endforeach
    </div>
@endsection
