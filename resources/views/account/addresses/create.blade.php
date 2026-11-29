@extends('layouts.app')

@section('content')
    <h1 class="mb-6 text-h3 font-bold tracking-heading text-ink">New Address</h1>

    <form method="POST" action="{{ route('account.addresses.store') }}" class="max-w-lg">
        @csrf

        @include('account.addresses._form')

        <x-button type="submit" variant="dark" class="mt-6">Save Address</x-button>
    </form>
@endsection
