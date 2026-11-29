@extends('layouts.app')

@section('content')
    <h1 class="text-h2 font-bold tracking-heading text-ink">Welcome, {{ auth()->user()->name }}</h1>

    <div class="mt-6 space-y-2 text-body">
        <a href="{{ route('account.orders.index') }}" class="font-semibold text-navy hover:underline">View your orders</a>
        <a href="{{ route('account.digital-library') }}" class="block font-semibold text-navy hover:underline">My Digital Library</a>
    </div>
@endsection
