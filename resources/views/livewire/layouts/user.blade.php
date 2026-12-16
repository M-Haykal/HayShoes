<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'My Account') — {{ config('app.name', 'HayShoes') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @yield('styles')
</head>

<body
    class="min-h-screen flex flex-col bg-white text-[#1d1d1f] antialiased selection:bg-[#1d1d1f]/15 selection:text-[#1d1d1f]"
    style="font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Display', 'SF Pro Text', 'Inter', 'Helvetica Neue', Arial, sans-serif;">
    @include('partials.store-navbar')

    <main class="flex-1">@yield('content')</main>

    @include('partials.store-footer')

    @livewireScripts
    @yield('scripts')
</body>

</html>
