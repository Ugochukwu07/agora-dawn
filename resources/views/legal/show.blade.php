@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-3xl">
        <h1 class="mb-2 text-h2 font-bold tracking-heading text-ink">{{ $document->title }}</h1>
        <p class="mb-8 text-body-sm text-ink-muted">Last updated {{ $document->updated_at->format('F j, Y') }}</p>

        <div class="space-y-4 text-body text-ink-secondary">
            @foreach (preg_split('/\n\s*\n/', trim($document->body)) as $paragraph)
                <p>{{ $paragraph }}</p>
            @endforeach
        </div>
    </div>
@endsection
