<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'HayShoes') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen flex flex-col bg-white text-[#1d1d1f] antialiased selection:bg-[#1d1d1f]/15 selection:text-[#1d1d1f]" style="font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Display', 'SF Pro Text', 'Inter', 'Helvetica Neue', Arial, sans-serif;">
        <!-- Minimalist Apple Store Header -->
        <header class="sticky top-0 z-50 h-12 w-full bg-white/80 backdrop-blur-xl border-b border-[#d2d2d7]/60">
            <div class="max-w-[980px] mx-auto px-5 h-full flex items-center justify-between">
                <a href="/" wire:navigate class="inline-flex items-center gap-2 text-[#1d1d1f] hover:opacity-75 transition-opacity">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z" />
                        <line x1="3" y1="6" x2="21" y2="6" />
                        <path d="M16 10a4 4 0 0 1-8 0" />
                    </svg>
                    <span class="text-[15px] font-semibold tracking-tight">{{ config('app.name', 'HayShoes') }}</span>
                </a>

                <nav class="flex items-center gap-6 text-xs font-normal text-[#1d1d1f]/80">
                    <a href="/" wire:navigate class="hover:text-[#1d1d1f] transition-colors">Store</a>
                    @guest
                        @if (Route::has('login') && !request()->routeIs('login'))
                            <a href="{{ route('login') }}" wire:navigate class="hover:text-[#1d1d1f] transition-colors">Sign In</a>
                        @endif
                        @if (Route::has('register') && !request()->routeIs('register'))
                            <a href="{{ route('register') }}" wire:navigate class="hover:text-[#1d1d1f] transition-colors">Create Account</a>
                        @endif
                    @endguest
                </nav>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-1 flex flex-col items-center justify-center px-5 py-12 sm:py-16">
            <div class="w-full max-w-[420px]">
                {{ $slot }}
            </div>
        </main>

        <!-- Minimalist Apple Store Footer -->
        <footer class="border-t border-[#d2d2d7]/60 bg-[#f5f5f7] py-5 px-5">
            <div class="max-w-[980px] mx-auto flex flex-col sm:flex-row items-center justify-between gap-2 text-[12px] text-[#6e6e73]">
                <p>Copyright &copy; {{ date('Y') }} {{ config('app.name', 'HayShoes') }}. All rights reserved.</p>
                <p class="text-[#86868b]">Designed for effortless shopping.</p>
            </div>
        </footer>

        @livewireScripts
    </body>
</html>
