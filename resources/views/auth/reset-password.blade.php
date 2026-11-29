@extends('layouts.guest')

@section('content')
    <h1 class="mb-6 text-h3 font-bold tracking-heading text-ink">Reset Password</h1>

    <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <x-forms.input type="email" name="email" label="Email" value="{{ old('email', $request->email) }}" required autofocus />

        <x-forms.input type="password" name="password" label="Password" required />

        <x-forms.input type="password" name="password_confirmation" label="Confirm Password" required />

        <x-button type="submit" variant="dark" class="w-full">Reset Password</x-button>
    </form>
@endsection
