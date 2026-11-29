@extends('layouts.app')

@section('content')
    <h1 class="mb-6 text-h3 font-bold tracking-heading text-ink">Edit Address</h1>

    <form method="POST" action="{{ route('account.addresses.update', $address) }}" class="max-w-lg">
        @csrf
        @method('PUT')

        @include('account.addresses._form')

        <x-button type="submit" variant="dark" class="mt-6">Update Address</x-button>
    </form>
@endsection
