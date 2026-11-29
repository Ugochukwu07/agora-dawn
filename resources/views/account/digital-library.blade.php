@extends('layouts.app')

@section('content')
    <h1 class="mb-6 text-h2 font-bold tracking-heading text-ink">My Digital Library</h1>

    @if ($items->isEmpty())
        <p class="text-body text-ink-secondary">You haven't purchased any digital products yet.</p>
    @else
        <div class="space-y-4 rounded-card border border-border bg-surface p-6 shadow-subtle">
            @foreach ($items as $item)
                @include('orders._digital-asset-list', ['order' => $item->order, 'product' => $item->product])
            @endforeach
        </div>
    @endif
@endsection
