<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'HayShoes') }} — Store</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body
    class="min-h-screen flex flex-col bg-white text-[#1d1d1f] antialiased selection:bg-[#1d1d1f]/15 selection:text-[#1d1d1f]"
    style="font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Display', 'SF Pro Text', 'Inter', 'Helvetica Neue', Arial, sans-serif;">
    <!-- Apple Store Style Sticky Header -->
    <header class="sticky top-0 z-50 h-12 w-full bg-white/80 backdrop-blur-xl border-b border-[#d2d2d7]/60">
        <div class="max-w-[1024px] mx-auto px-5 h-full flex items-center justify-between">
            <a href="{{ route('home') }}"
                class="inline-flex items-center gap-2 text-[#1d1d1f] hover:opacity-75 transition-opacity">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z" />
                    <line x1="3" y1="6" x2="21" y2="6" />
                    <path d="M16 10a4 4 0 0 1-8 0" />
                </svg>
                <span class="text-[15px] font-semibold tracking-tight">{{ config('app.name', 'HayShoes') }}</span>
            </a>

            <nav class="hidden md:flex items-center gap-8 text-[12px] font-normal text-[#1d1d1f]/80">
                <a href="#collection" class="hover:text-[#1d1d1f] transition-colors">Store</a>
                <a href="#featured" class="hover:text-[#1d1d1f] transition-colors">New Arrivals</a>
                <a href="#highlights" class="hover:text-[#1d1d1f] transition-colors">Why HayShoes</a>
            </nav>

            <div class="flex items-center gap-4 text-[12px]">
                @auth
                    @php
                        $avatarColors = ['#2563eb', '#7c3aed', '#db2777', '#ea580c', '#059669', '#0891b2', '#c026d3', '#4f46e5'];
                        $avatarColor = $avatarColors[crc32((string) auth()->id()) % count($avatarColors)];
                    @endphp

                    <x-dropdown align="right" width="56">
                        <x-slot name="trigger">
                            <button type="button"
                                class="inline-flex items-center gap-2 rounded-full py-1 pl-1 pr-2 text-[#1d1d1f]/80 transition-colors hover:bg-[#f5f5f7] hover:text-[#1d1d1f]"
                                aria-haspopup="true">
                                @if (auth()->user()->photo_path)
                                    <img src="{{ asset('storage/' . auth()->user()->photo_path) }}" class="h-8 w-8 rounded-full object-cover" alt="Foto profil">
                                @else
                                    <span class="flex h-8 w-8 items-center justify-center rounded-full text-sm font-medium text-white" style="background-color: {{ $avatarColor }}" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 2)) }}</span>
                                @endif
                                <span class="max-w-[8rem] truncate">{{ auth()->user()->name }}</span>
                                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd"
                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                        clip-rule="evenodd" />
                                </svg>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <a href="{{ route('user.dashboard') }}" wire:navigate
                                class="block w-full px-4 py-2 text-left text-sm text-[#1d1d1f] transition-colors hover:bg-[#f5f5f7]">
                                Dashboard
                            </a>
                            <a href="{{ route('user.orders.index') }}" wire:navigate
                                class="block w-full px-4 py-2 text-left text-sm text-[#1d1d1f] transition-colors hover:bg-[#f5f5f7]">
                                Orders
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                    class="block w-full px-4 py-2 text-left text-sm text-[#1d1d1f] transition-colors hover:bg-[#f5f5f7]">
                                    Sign Out
                                </button>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}" class="text-[#1d1d1f]/80 hover:text-[#1d1d1f] transition-colors">
                            Sign In
                        </a>
                    @endif
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}"
                            class="rounded-full bg-[#1d1d1f] px-3.5 py-1 text-white font-medium hover:bg-[#000000] transition-colors">
                            Create Account
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </header>

    <main class="flex-1">
        {{ $slot }}
    </main>

    <footer class="border-t border-[#d2d2d7]/60 bg-[#f5f5f7] px-5 py-10">
        <div class="mx-auto grid max-w-[1024px] gap-8 sm:grid-cols-2">
            <div><p class="text-sm font-semibold text-[#1d1d1f]">Pembayaran aman dan mudah</p><p class="mt-2 max-w-md text-xs leading-relaxed text-[#6e6e73]">Pilihan pembayaran yang tersedia akan ditampilkan saat checkout. Pastikan detail dan status pembayaran pada halaman pesanan sebelum menyelesaikan transaksi.</p></div>
            <div><p class="text-sm font-semibold text-[#1d1d1f]">Metode pembayaran</p><div class="mt-3 flex flex-wrap gap-2 text-[11px] font-medium text-[#4b4b50]"><span class="rounded-lg border border-[#d2d2d7] bg-white px-3 py-2">Virtual Account</span><span class="rounded-lg border border-[#d2d2d7] bg-white px-3 py-2">E-Wallet</span><span class="rounded-lg border border-[#d2d2d7] bg-white px-3 py-2">Kartu debit/kredit</span><span class="rounded-lg border border-[#d2d2d7] bg-white px-3 py-2">QRIS</span></div><p class="mt-2 text-[11px] text-[#86868b]">Ketersediaan metode mengikuti opsi checkout.</p></div>
        </div>
        <div class="mx-auto mt-8 flex max-w-[1024px] flex-col justify-between gap-2 border-t border-[#d2d2d7]/60 pt-5 text-[11px] text-[#6e6e73] sm:flex-row"><p>Copyright &copy; {{ date('Y') }} {{ config('app.name', 'HayShoes') }}. All rights reserved.</p><p>Designed for effortless shopping.</p></div>
    </footer>

    @livewireScripts
</body>

</html>
