@extends('layouts.app')

@section('title', $category->name.' — '.config('app.name'))
@section('meta_description', Str::limit(strip_tags($category->description ?? ''), 155))

@section('content')
    <div class="mb-10">
        @if ($category->imageUrl())
            <div class="mb-6 h-48 w-full overflow-hidden rounded-card border border-border">
                <img src="{{ $category->imageUrl() }}" alt="{{ $category->name }}" class="h-full w-full object-cover">
            </div>
        @endif
        <h1 class="text-h2 font-bold tracking-heading text-ink">{{ $category->name }}</h1>
        @if ($category->description)
            <div class="rich-text-content mt-2">{!! $category->description !!}</div>
        @endif
    </div>

    <livewire:product-browser :category="$category->slug" />
@endsection
