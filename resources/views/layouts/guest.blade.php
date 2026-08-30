<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'CodeKrupa') }} · Portal Authentication</title>

        <!-- Favicon & Mobile Icons -->
        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}" />
        <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}" />
        <link rel="apple-touch-icon" href="{{ asset('favicon.svg') }}" />
        <meta name="theme-color" content="#4f46e5" />

        <!-- Fonts -->
        <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            * { font-family: 'Inter', system-ui, sans-serif; }
        </style>
    </head>
    <body class="font-sans text-slate-900 antialiased bg-[#faf5ff]">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-8 sm:pt-0 px-4 bg-gradient-to-b from-[#faf5ff] to-indigo-50/50">
            <div>
                <a href="{{ route('home') }}">
                    <x-application-logo />
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-8 py-8 bg-white shadow-xl shadow-indigo-500/5 border border-indigo-100/60 overflow-hidden rounded-3xl">
                {{ $slot }}
            </div>

            <div class="mt-6 text-center text-xs text-slate-400">
                <a href="{{ route('home') }}" class="hover:text-indigo-600 font-semibold">← Return to CodeKrupa Home</a>
            </div>
        </div>
    </body>
</html>
