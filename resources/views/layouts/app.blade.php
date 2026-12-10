<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'vremeto.be') }}</title>

    @fonts

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-lilac-soft font-sans text-ink antialiased lg:flex lg:h-dvh lg:flex-col">

@include('partials.header')

<main class="mx-auto max-w-300 px-4 pt-1 md:px-8 md:pt-6 lg:flex lg:min-h-0 lg:w-full lg:flex-1 lg:flex-col lg:pt-0">
    @yield('content')
</main>

@include('partials.footer')

@stack('scripts')
</body>
</html>
