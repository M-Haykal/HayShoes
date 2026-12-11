<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'My Account') — {{ config('app.name', 'HayShoes') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f7f7f8] text-[#1d1d1f] antialiased" style="font-family:-apple-system,BlinkMacSystemFont,'SF Pro Display','Inter','Helvetica Neue',Arial,sans-serif">
    <header class="sticky top-0 z-40 border-b border-[#d2d2d7]/60 bg-white/85 backdrop-blur-xl"><div class="mx-auto flex h-14 max-w-[1120px] items-center justify-between px-5"><a href="{{ route('home') }}" class="flex items-center gap-2 font-semibold tracking-tight"><span class="flex h-8 w-8 items-center justify-center rounded-xl bg-[#1d1d1f] text-sm text-white">H</span>HayShoes</a><nav class="hidden items-center gap-6 text-sm text-[#6e6e73] sm:flex"><a href="{{ route('user.dashboard') }}" class="hover:text-[#1d1d1f]">Overview</a><a href="{{ route('user.orders.index') }}" class="hover:text-[#1d1d1f]">Orders</a><a href="{{ route('profile') }}" class="hover:text-[#1d1d1f]">Profile</a></nav><div class="flex items-center gap-3 text-sm"><span class="hidden text-[#6e6e73] md:inline">{{ auth()->user()?->name }}</span><form method="POST" action="{{ route('logout') }}">@csrf<button class="font-medium hover:underline">Sign Out</button></form></div></div></header>
    <main>{{ $slot }}</main>
    <footer class="border-t border-[#d2d2d7]/60 bg-white px-5 py-6 text-center text-xs text-[#6e6e73]">Copyright &copy; {{ date('Y') }} HayShoes. Designed for effortless shopping.</footer>
    @livewireScripts
</body>
</html>
