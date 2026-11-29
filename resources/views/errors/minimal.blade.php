<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ $heading }} — {{ config('app.name', 'Laravel') }}</title>

        @fonts

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="flex min-h-screen flex-col items-center justify-center bg-bg px-4 font-sans text-ink antialiased">
        <p class="text-body-sm font-semibold tracking-label uppercase text-ink-muted">Error {{ $code }}</p>
        <h1 class="mt-2 text-h2 font-bold tracking-heading text-ink">{{ $heading }}</h1>
        <p class="mt-3 max-w-md text-center text-body text-ink-secondary">{{ $message }}</p>
        <x-button :href="url('/')" variant="dark" class="mt-8">Back to home</x-button>
    </body>
</html>
