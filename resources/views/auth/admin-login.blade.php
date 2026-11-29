@extends('layouts.guest')

@section('content')
    <h1 class="mb-6 text-h3 font-bold tracking-heading text-ink">Admin Login</h1>

    <form method="POST" action="{{ route('admin.login.store') }}" class="space-y-4">
        @csrf

        <x-forms.input type="email" name="email" label="Email" value="{{ old('email') }}" required autofocus />

        <x-forms.input type="password" name="password" label="Password" required />

        <x-button type="submit" variant="dark" class="w-full">Login</x-button>
    </form>
@endsection
