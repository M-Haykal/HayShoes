<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'My Account') — {{ config('app.name', 'HayShoes') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @yield('styles')
</head>

<body class="min-h-screen bg-white text-[#1d1d1f] antialiased selection:bg-[#1d1d1f]/15 selection:text-[#1d1d1f]"
    style="font-family:-apple-system,BlinkMacSystemFont,'SF Pro Display','Inter','Helvetica Neue',Arial,sans-serif">
    <header class="sticky top-0 z-50 h-12 w-full border-b border-[#d2d2d7]/60 bg-white/80 backdrop-blur-xl">
        <div class="mx-auto flex h-full max-w-[1024px] items-center justify-between px-5"><a href="{{ route('home') }}"
                class="inline-flex items-center gap-2 text-[#1d1d1f] hover:opacity-75"><svg class="h-5 w-5"
                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true">
                    <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z" />
                    <path d="M3 6h18M16 10a4 4 0 0 1-8 0" />
                </svg><span
                    class="text-[15px] font-semibold tracking-tight">{{ config('app.name', 'HayShoes') }}</span></a>
            <nav class="hidden items-center gap-8 text-xs text-[#1d1d1f]/80 md:flex"><a
                    href="{{ route('home') }}#collection" class="hover:text-black">Store</a><a
                    href="{{ route('home') }}#featured" class="hover:text-black">New Arrivals</a><a
                    href="{{ route('home') }}#highlights" class="hover:text-black">Why HayShoes</a></nav>
            <div class="flex items-center gap-4 text-xs">
                @php($avatarColors = ['#2563eb', '#7c3aed', '#db2777', '#ea580c', '#059669', '#0891b2', '#c026d3', '#4f46e5'])@php($avatarColor = $avatarColors[crc32((string) auth()->id()) % count($avatarColors)])<x-dropdown align="right"
                    width="56"><x-slot name="trigger"><button type="button"
                            class="inline-flex items-center gap-2 rounded-full py-1 pl-1 pr-2 text-[#1d1d1f]/80 hover:bg-[#f5f5f7]"
                            aria-haspopup="true"><span
                                @if (auth()->user()->photo_path)
                                    <img src="{{ asset('storage/' . auth()->user()->photo_path) }}" class="h-8 w-8 rounded-full object-cover" alt="Foto profil">
                                @else
                                    <span class="flex h-8 w-8 items-center justify-center rounded-full text-sm font-medium text-white" style="background-color:{{ $avatarColor }}">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 2)) }}</span>
                                @endif
                                <span
                                class="max-w-[8rem] truncate">{{ auth()->user()->name }}</span><svg class="h-4 w-4"
                                viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd"
                                    d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                    clip-rule="evenodd" />
                            </svg></button></x-slot><x-slot name="content"><a href="{{ route('user.dashboard') }}"
                            wire:navigate class="block w-full px-4 py-2 text-sm hover:bg-[#f5f5f7]">Dashboard</a><a
                            href="{{ route('user.orders.index') }}" wire:navigate
                            class="block w-full px-4 py-2 text-sm hover:bg-[#f5f5f7]">Orders</a><a
                            href="{{ route('profile') }}" wire:navigate
                            class="block w-full px-4 py-2 text-sm hover:bg-[#f5f5f7]">Edit Profile</a>
                        <form method="POST" action="{{ route('logout') }}">@csrf<button
                                class="block w-full px-4 py-2 text-left text-sm hover:bg-[#f5f5f7]">Sign Out</button>
                        </form>
                    </x-slot></x-dropdown></div>
        </div>
    </header>
    <main>@yield('content')</main>
    <footer class="border-t bg-white py-6 text-center text-xs text-gray-500">Copyright &copy; {{ date('Y') }}
        HayShoes</footer>
    @livewireScripts
    @yield('scripts')
</body>

</html>
