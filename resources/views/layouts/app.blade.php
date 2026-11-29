<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>@yield('title', config('app.name', 'Laravel'))</title>
        <meta name="description" content="@yield('meta_description', 'Hydrogen Tech Store — technology products for professionals and businesses.')">
        <link rel="canonical" href="{{ url()->current() }}">

        <meta property="og:title" content="@yield('title', config('app.name', 'Laravel'))">
        <meta property="og:description" content="@yield('meta_description', 'Hydrogen Tech Store — technology products for professionals and businesses.')">
        <meta property="og:type" content="website">
        <meta property="og:url" content="{{ url()->current() }}">

        @fonts

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-bg font-sans text-ink antialiased">
        @include('partials.nav')

        <main class="mx-auto max-w-page px-4 py-12 sm:px-6 lg:px-8">
            @yield('content')
        </main>

        @include('partials.footer')
    </body>
</html>
