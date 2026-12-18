<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin Studio') — {{ config('app.name', 'HayShoes') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#f5f5f7] text-[#1d1d1f] antialiased"
    style="font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Display', 'SF Pro Text', 'Inter', 'Helvetica Neue', Arial, sans-serif;">
    <div class="min-h-screen flex">
        <!-- Dark Pro Admin Sidebar (Distinct from User Storefront) -->
        <aside class="w-64 shrink-0 bg-[#1d1d1f] text-white flex flex-col justify-between hidden md:flex">
            <div>
                <div class="h-14 px-6 flex items-center gap-2.5 border-b border-white/10">
                    <span
                        class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-white text-[#1d1d1f] text-xs font-bold">H</span>
                    <div>
                        <span
                            class="text-[14px] font-semibold tracking-tight block leading-none">{{ config('app.name', 'HayShoes') }}</span>
                        <span class="text-[11px] text-[#86868b]">Admin Studio</span>
                    </div>
                </div>

                <nav class="p-4 space-y-1 text-[13px]">
                    <a wire:navigate href="{{ route('admin.dashboard') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-white/12 text-white font-medium' : 'text-[#a1a1a6] hover:text-white hover:bg-white/5' }}">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                        </svg>
                        Overview
                    </a>

                    @php
                        $adminMenus = [
                            ['permission' => 'manage_products', 'route' => 'admin.products.index', 'pattern' => 'admin.products.*', 'label' => 'Shoe Catalog'],
                            ['permission' => 'manage_inventory', 'route' => 'admin.inventory', 'pattern' => 'admin.inventory', 'label' => 'Inventory'],
                            ['permission' => 'manage_production', 'route' => 'admin.production', 'pattern' => 'admin.production', 'label' => 'Production'],
                            ['permission' => 'manage_customer_orders', 'route' => 'admin.orders', 'pattern' => 'admin.orders', 'label' => 'Orders'],
                            ['permission' => 'view_all_customers', 'route' => 'admin.customers', 'pattern' => 'admin.customers', 'label' => 'Customers'],
                            ['permission' => 'manage_promo_banners', 'route' => 'admin.promotions', 'pattern' => 'admin.promotions', 'label' => 'Promo Banners'],
                            ['permission' => 'manage_staff_roles', 'route' => 'admin.staff', 'pattern' => 'admin.staff', 'label' => 'Users & Roles'],
                        ];
                    @endphp
                    @foreach ($adminMenus as $menu)
                        @if (auth()->user()?->hasPermission($menu['permission']))
                            <a wire:navigate href="{{ route($menu['route']) }}"
                                class="flex items-center gap-3 rounded-xl px-3 py-2.5 transition-colors {{ request()->routeIs($menu['pattern']) ? 'bg-white/12 font-medium text-white' : 'text-[#a1a1a6] hover:bg-white/5 hover:text-white' }}">
                                <span class="inline-flex h-5 w-5 items-center justify-center rounded-md bg-white/10 text-[10px]">{{ strtoupper(substr($menu['label'], 0, 1)) }}</span>
                                {{ $menu['label'] }}
                            </a>
                        @endif
                    @endforeach

                    <a wire:navigate href="{{ route('home') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-[#a1a1a6] hover:text-white hover:bg-white/5 transition-colors">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                        </svg>
                        View Storefront
                    </a>
                </nav>
            </div>

            <div class="p-4 border-t border-white/10">
                <div class="flex items-center justify-between gap-2 px-2">
                    <div class="min-w-0">
                        <p class="text-[13px] font-medium text-white truncate">{{ auth()->user()?->name ?? 'Admin' }}
                        </p>
                        <p class="text-[11px] text-[#86868b] truncate">
                            {{ auth()->user()?->roles()->first()?->label ?? 'Staff' }}</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-[12px] text-[#ffffff] hover:underline">
                            Sign Out
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Admin Workspace -->
        <div class="flex-1 flex flex-col min-w-0">
            <header
                class="h-14 bg-white/85 backdrop-blur-xl border-b border-[#d2d2d7]/60 px-6 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <h1 class="text-[16px] font-semibold tracking-tight text-[#1d1d1f]">
                        @yield('header', 'Admin Dashboard')
                    </h1>
                </div>
                <div class="flex items-center gap-3 text-[12px] text-[#6e6e73]">
                    <span
                        class="inline-flex items-center gap-1.5 rounded-full bg-[#e8f8ed] px-2.5 py-1 text-[11px] font-medium text-[#1e7e34]">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#248a3d]"></span>
                        Store Live
                    </span>
                </div>
            </header>

            <main class="flex-1 p-6 lg:p-8 max-w-6xl w-full mx-auto">
                @yield('content')
            </main>
        </div>
    </div>
    @livewireScripts
</body>

</html>
