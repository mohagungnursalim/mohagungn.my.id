<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- PWA Progress -->
        <link rel="manifest" href="/manifest.json?v=2">
        <meta name="theme-color" content="#ffffff">
        <script>
            if ('serviceWorker' in navigator) {
                window.addEventListener('load', function() {
                    navigator.serviceWorker.register('/sw.js').then(function(reg) {
                        console.log('SW registered:', reg.scope);
                    }).catch(function(err) {
                        console.log('SW registration failed:', err);
                    });
                });
            }
        </script>
    </head>
    <body class="font-sans text-black antialiased bg-white">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
            <div>
                <a href="/" wire:navigate.hover class="outline-none">
                    <x-application-logo class="w-16 h-16 sm:w-20 sm:h-20 fill-current text-white drop-shadow-md" />
                </a>
            </div>

            <div class="w-full sm:max-w-sm mt-4 px-8 py-8 bg-white border border-gray-200 rounded-2xl shadow-sm">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
