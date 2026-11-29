@extends('layouts.guest')

@section('content')
    <h1 class="mb-6 text-h3 font-bold tracking-heading text-ink">Login</h1>

    @if (session('status'))
        <div class="mb-4 text-body-sm font-semibold text-success">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <x-forms.input type="email" name="email" label="Email" value="{{ old('email') }}" required autofocus />

        <x-forms.input type="password" name="password" label="Password" required />

        <div class="flex items-center justify-between">
            <x-forms.checkbox name="remember" label="Remember me" />
            <a href="{{ route('password.request') }}" class="text-body-sm font-semibold text-ink-secondary hover:text-navy">Forgot password?</a>
        </div>

        <x-button type="submit" variant="dark" class="w-full">Login</x-button>
    </form>

    <p class="mt-6 text-body-sm text-ink-secondary">
        Don't have an account? <a href="{{ route('register') }}" class="font-semibold text-navy">Register</a>
    </p>
@endsection
