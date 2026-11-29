@extends('layouts.guest')

@section('content')
    <h1 class="mb-4 text-h3 font-bold tracking-heading text-ink">Forgot Password</h1>

    <p class="mb-6 text-body-sm text-ink-secondary">
        Enter your email address and we will send you a password reset link.
    </p>

    @if (session('status'))
        <div class="mb-4 text-body-sm font-semibold text-success">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <x-forms.input type="email" name="email" label="Email" value="{{ old('email') }}" required autofocus />

        <x-button type="submit" variant="dark" class="w-full">Email Password Reset Link</x-button>
    </form>
@endsection
