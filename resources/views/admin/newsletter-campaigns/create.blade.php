@extends('layouts.admin')

@section('content')
    <h1 class="mb-6 text-h3 font-bold tracking-heading text-ink">New Campaign</h1>

    <form method="POST" action="{{ route('admin.newsletter-campaigns.store') }}" class="max-w-3xl">
        @csrf

        <x-forms.input type="text" name="subject" label="Subject" value="{{ old('subject') }}" required autofocus />

        <x-forms.textarea name="body" label="Message" rows="14" class="mt-4" required>{{ old('body') }}</x-forms.textarea>

        <p class="mt-4 text-body-sm text-ink-muted">
            This will be emailed to
            <span class="font-semibold text-ink">{{ $subscriberCount }}</span>
            {{ $subscriberCount === 1 ? 'subscriber' : 'subscribers' }}.
        </p>

        <x-button type="submit" variant="dark" class="mt-6" :disabled="$subscriberCount === 0">
            Send Campaign
        </x-button>
    </form>
@endsection
