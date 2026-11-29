@extends('layouts.guest')

@section('content')
    <h1 class="mb-6 text-h3 font-bold tracking-heading text-ink">Register</h1>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <x-forms.input type="text" name="name" label="Name" value="{{ old('name') }}" required autofocus />

        <x-forms.input type="email" name="email" label="Email" value="{{ old('email') }}" required />

        <x-forms.input type="password" name="password" label="Password" required />

        <x-forms.input type="password" name="password_confirmation" label="Confirm Password" required />

        <label class="flex items-start gap-2 text-body-sm text-ink-secondary">
            <input type="checkbox" name="terms_accepted" value="1" @checked(old('terms_accepted')) required
                class="mt-0.5 h-4 w-4 rounded border-border text-accent focus:ring-accent">
            <span>
                I agree to the <a href="{{ route('legal.terms') }}" target="_blank" class="font-semibold text-navy hover:underline">Terms &amp; Conditions</a>
                and <a href="{{ route('legal.privacy') }}" target="_blank" class="font-semibold text-navy hover:underline">Privacy Policy</a>
            </span>
        </label>
        @error('terms_accepted')
            <p class="text-body-sm text-danger">{{ $message }}</p>
        @enderror

        <x-button type="submit" variant="dark" class="w-full">Register</x-button>
    </form>

    <p class="mt-6 text-body-sm text-ink-secondary">
        Already have an account? <a href="{{ route('login') }}" class="font-semibold text-navy">Login</a>
    </p>
@endsection
