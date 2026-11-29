@extends('layouts.app')

@section('content')
    <div class="mb-6 flex items-center justify-between">
        <div>
            <p class="text-caption font-semibold tracking-label text-ink-muted uppercase">Reading</p>
            <h1 class="text-h2 font-bold tracking-heading text-ink">{{ $asset->original_filename }}</h1>
        </div>
        <x-button :href="route('orders.show', $order)" variant="secondary">Back to Order</x-button>
    </div>

    <div class="overflow-hidden rounded-card border border-border bg-surface shadow-subtle">
        @if (str_starts_with($asset->mime_type, 'video/'))
            <video controls class="h-[75vh] w-full bg-black" src="{{ $streamUrl }}"></video>
        @elseif (str_starts_with($asset->mime_type, 'audio/'))
            <div class="p-6">
                <audio controls class="w-full" src="{{ $streamUrl }}"></audio>
            </div>
        @elseif ($asset->mime_type === 'application/pdf')
            <embed src="{{ $streamUrl }}" type="application/pdf" class="h-[85vh] w-full">
        @else
            <div class="p-10 text-center">
                <p class="mb-4 text-body text-ink-secondary">This file type can't be previewed in the browser.</p>
                <x-button :href="$streamUrl" variant="dark">Open File</x-button>
            </div>
        @endif
    </div>

    <p class="mt-3 text-caption text-ink-muted">This link expires after a short time — return to your order page to open it again.</p>
@endsection
