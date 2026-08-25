<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>ROASTORA — Honest feedback for better projects</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans">
        <div class="relative flex min-h-screen items-center justify-center overflow-hidden bg-stone-50 px-4 py-10">
            <div class="absolute -left-24 top-12 h-72 w-72 rounded-full bg-orange-200/40 blur-3xl"></div>
            <div class="absolute -right-24 bottom-0 h-80 w-80 rounded-full bg-amber-100 blur-3xl"></div>
            <div class="relative w-full max-w-md">
                <div class="mb-7 text-center">
                    <x-brand class="justify-center text-xl" />
                    <p class="mt-3 text-sm text-slate-500">Honest feedback for better projects.</p>
                </div>
                <div class="roast-card px-6 py-7 sm:px-8">
                {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
