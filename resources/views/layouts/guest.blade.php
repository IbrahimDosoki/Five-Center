<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Five Center') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased bg-[#f8fafc]">
        <div class="min-h-screen flex flex-col justify-center items-center py-12 px-4 sm:px-6 lg:px-8">
            <!-- Brand Logo Header -->
            <div class="mb-8 text-center">
                <a href="/" class="inline-flex items-center gap-3 group">
                    <div class="w-11 h-11 rounded-xl bg-indigo-600 text-white font-bold flex items-center justify-center text-lg shadow-md group-hover:bg-indigo-700 transition-colors">
                        5
                    </div>
                    <div class="text-left">
                        <span class="block font-bold text-gray-900 tracking-tight text-lg leading-none">FIVE CENTER</span>
                        <span class="block text-xs font-medium text-gray-500 tracking-wider uppercase mt-0.5">Educational Platform</span>
                    </div>
                </a>
            </div>

            <!-- Main Auth Card Container -->
            <div class="w-full sm:max-w-md bg-white shadow-[0px_4px_25px_rgba(0,0,0,0.06)] border border-gray-200/80 rounded-2xl p-6 sm:p-8">
                {{ $slot }}
            </div>

            <!-- Footer info -->
            <div class="mt-8 text-center text-xs text-gray-500">
                &copy; {{ date('Y') }} Five Center. All rights reserved.
            </div>
        </div>
    </body>
</html>
