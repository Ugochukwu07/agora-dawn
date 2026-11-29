@extends('layouts.admin')

@section('content')
    <h1 class="mb-6 text-h3 font-bold tracking-heading text-ink">Edit {{ $document->title }}</h1>

    @if (session('status'))
        <p class="mb-4 text-body-sm font-semibold text-success">{{ session('status') }}</p>
    @endif

    <form method="POST" action="{{ route('admin.documents.update', $document) }}" class="max-w-3xl">
        @csrf
        @method('PUT')

        <x-forms.input type="text" name="title" label="Title" value="{{ old('title', $document->title) }}" required />

        <x-forms.textarea name="body" label="Content" rows="18" class="mt-4" required>{{ old('body', $document->body) }}</x-forms.textarea>

        <div class="mt-4">
            <x-forms.checkbox name="notify_subscribers" label="Email customers who consented to be contacted about this update" />
        </div>

        <x-button type="submit" variant="dark" class="mt-6">Save Changes</x-button>
    </form>
@endsection
