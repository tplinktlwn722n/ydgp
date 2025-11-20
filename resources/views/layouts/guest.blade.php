<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Admin</title>

        <!-- Favicon -->
        <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/yayasan-darma-guna-putra.png') }}">
        <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/yayasan-darma-guna-putra.png') }}">
        <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/yayasan-darma-guna-putra.png') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Styles -->
        @livewireStyles
    </head>
    <body>
        <div class="font-sans text-gray-900 antialiased relative">
            <!-- Tombol Back -->
            <a href="{{ url('/') }}" class="fixed top-6 left-6 z-50 inline-flex items-center justify-center w-12 h-12 rounded-full bg-white shadow-lg hover:bg-yayasan-green hover:text-white transition-all duration-300 group">
                <svg class="w-6 h-6 text-gray-700 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
            </a>
            
            {{ $slot }}
        </div>

        @livewireScripts
    </body>
</html>
