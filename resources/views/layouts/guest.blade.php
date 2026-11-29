<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>

        @fonts

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-bg font-sans text-ink antialiased">
        <div class="flex min-h-screen flex-col items-center justify-center px-4">
            <a href="{{ url('/') }}" class="mb-8 text-h4 font-bold tracking-heading text-navy">
                {{ config('app.name', 'Laravel') }}
            </a>

            <div class="w-full max-w-md rounded-card border border-border bg-surface p-8 shadow-card">
                @yield('content')
            </div>
        </div>
    </body>
</html>
