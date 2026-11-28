<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Car Rental') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-slate-800 antialiased bg-slate-50">
        <div class="relative min-h-screen flex flex-col items-center justify-center px-4 py-12 overflow-hidden">
            <!-- Soft brand background, matching the rest of the site -->
            <div class="absolute inset-0 -z-10 bg-gradient-to-br from-indigo-100 via-slate-50 to-blue-100" aria-hidden="true"></div>
            <div class="absolute -top-32 -right-32 -z-10 h-96 w-96 rounded-full bg-indigo-300/30 blur-3xl" aria-hidden="true"></div>
            <div class="absolute -bottom-32 -left-32 -z-10 h-96 w-96 rounded-full bg-blue-300/30 blur-3xl" aria-hidden="true"></div>

            <a href="{{ route('home') }}" class="mb-8">
                <x-application-logo />
            </a>

            <div class="w-full sm:max-w-md bg-white/90 backdrop-blur border border-white shadow-xl shadow-indigo-900/5 rounded-3xl px-6 sm:px-8 py-8">
                {{ $slot }}
            </div>

            <a href="{{ route('home') }}" class="mt-6 text-sm text-slate-500 hover:text-indigo-600">
                ← Back to browsing cars
            </a>
        </div>
    </body>
</html>
