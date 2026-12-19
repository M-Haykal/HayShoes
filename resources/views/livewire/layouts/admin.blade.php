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
    <style>
        .admin-sidebar-scroll {
            scrollbar-width: thin;
            scrollbar-color: transparent transparent;
            scrollbar-gutter: stable;
        }

        .admin-sidebar-scroll:hover,
        .admin-sidebar-scroll:focus-within {
            scrollbar-color: #c7c7cc transparent;
        }

        .admin-sidebar-scroll::-webkit-scrollbar {
            width: 6px;
        }

        .admin-sidebar-scroll::-webkit-scrollbar-track {
            background: transparent;
        }

        .admin-sidebar-scroll::-webkit-scrollbar-thumb {
            border-radius: 9999px;
            background: transparent;
        }

        .admin-sidebar-scroll:hover::-webkit-scrollbar-thumb,
        .admin-sidebar-scroll:focus-within::-webkit-scrollbar-thumb {
            background: #c7c7cc;
        }
    </style>
</head>

<body class="min-h-screen bg-[#f5f5f7] p-0 text-[#1d1d1f] antialiased"
    style="font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Display', 'SF Pro Text', 'Inter', 'Helvetica Neue', Arial, sans-serif;">
    <div class="flex min-h-screen w-full bg-[#f5f5f7]">
        <aside
            class="sticky top-0 hidden h-screen w-[270px] shrink-0 flex-col gap-3 overflow-hidden bg-[#f5f5f7] p-3 md:flex">
            <div class="flex min-h-0 flex-1 flex-col">
                <div class="flex min-h-[72px] items-center gap-3 rounded-[20px] bg-white px-5">
                    <svg class="h-6 w-6 text-[#1d1d1f]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z" />
                        <path d="M3 6h18M16 10a4 4 0 0 1-8 0" />
                    </svg>
                    <div>
                        <span
                            class="block text-[15px] font-semibold tracking-tight">{{ config('app.name', 'HayShoes') }}</span>
                        <span class="text-[11px] text-[#6e6e73]">Operations</span>
                    </div>
                </div>

                <nav
                    class="admin-sidebar-scroll mt-3 min-h-0 flex-1 overflow-y-auto overscroll-contain rounded-[20px] bg-white px-3 py-4 text-[13px]">
                    <p class="px-3 pb-3 pt-1 text-[10px] font-medium uppercase tracking-[.12em] text-[#6e6e73]">Menu</p>
                    @php
                        $adminMenus = [
                            [
                                'permission' => 'view_operations_dashboard',
                                'route' => 'admin.dashboard',
                                'pattern' => 'admin.dashboard',
                                'label' => 'Dashboard',
                            ],
                            [
                                'permission' => 'manage_products',
                                'route' => 'admin.products.index',
                                'pattern' => 'admin.products.*',
                                'label' => 'Shoe Catalog',
                            ],
                            [
                                'permission' => 'manage_inventory',
                                'route' => 'admin.inventory',
                                'pattern' => 'admin.inventory',
                                'label' => 'Inventory',
                            ],
                            [
                                'permission' => 'manage_production',
                                'route' => 'admin.production',
                                'pattern' => 'admin.production',
                                'label' => 'Production',
                            ],
                            [
                                'permission' => 'manage_customer_orders',
                                'route' => 'admin.orders',
                                'pattern' => 'admin.orders',
                                'label' => 'Orders',
                            ],
                            [
                                'permission' => 'view_all_customers',
                                'route' => 'admin.customers',
                                'pattern' => 'admin.customers',
                                'label' => 'Customers',
                            ],
                            [
                                'permission' => 'manage_promo_banners',
                                'route' => 'admin.promotions',
                                'pattern' => 'admin.promotions',
                                'label' => 'Promo Banners',
                            ],
                            [
                                'permission' => 'manage_staff_roles',
                                'route' => 'admin.staff',
                                'pattern' => 'admin.staff',
                                'label' => 'Users & Roles',
                            ],
                        ];
                    @endphp
                    @foreach ($adminMenus as $menu)
                        @if (auth()->user()?->hasPermission($menu['permission']))
                            <a wire:navigate href="{{ route($menu['route']) }}"
                                class="flex items-center gap-3 rounded-xl px-3 py-2.5 transition-colors {{ request()->routeIs($menu['pattern']) ? 'bg-[#f5f5f7] font-semibold text-[#1d1d1f]' : 'text-[#6e6e73] hover:bg-[#f5f5f7] hover:text-[#1d1d1f]' }}">
                                <span
                                    class="inline-flex h-7 w-7 items-center justify-center rounded-lg {{ request()->routeIs($menu['pattern']) ? 'bg-white text-[#06c]' : 'bg-[#f5f5f7] text-[#6e6e73]' }} text-[10px] font-semibold">{{ strtoupper(substr($menu['label'], 0, 1)) }}</span>
                                <span>{{ $menu['label'] }}</span>
                            </a>
                        @endif
                    @endforeach

                    <div class="mt-5 border-t border-[#d2d2d7]/60 pt-4">
                        <p class="px-3 pb-2 text-[10px] font-medium uppercase tracking-[.12em] text-[#6e6e73]">General
                        </p>
                        <a wire:navigate href="{{ route('home') }}"
                            class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-[#6e6e73] transition-colors hover:bg-[#f5f5f7] hover:text-[#1d1d1f]">
                            <span
                                class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-[#f5f5f7] text-xs">↗</span>
                            <span>View Storefront</span>
                        </a>
                    </div>
                </nav>
            </div>

            <div class="rounded-[20px] bg-white p-3">
                <div x-data="{ profileOpen: false }" class="relative">
                    <button type="button" @click="profileOpen = !profileOpen"
                        @keydown.escape.window="profileOpen = false" :aria-expanded="profileOpen.toString()"
                        class="flex w-full items-center gap-3 rounded-xl border border-transparent px-2 py-2.5 text-left transition-colors hover:border-[#e5e5e7] hover:bg-[#f5f5f7] focus:border-[#d2d2d7] focus:outline-none">
                        @if (auth()->user()?->photo_path)
                            <img src="{{ asset('storage/' . auth()->user()->photo_path) }}" alt="Foto profil"
                                class="h-9 w-9 rounded-full object-cover">
                        @else
                            <span
                                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#f5f5f7] text-xs font-semibold text-[#1d1d1f]">{{ mb_strtoupper(mb_substr(auth()->user()?->name ?? 'H', 0, 2)) }}</span>
                        @endif
                        <span class="min-w-0 flex-1"><span
                                class="block truncate text-xs font-semibold text-[#1d1d1f]">{{ auth()->user()?->name ?? 'Admin' }}</span><span
                                class="mt-0.5 block truncate text-[10px] text-[#6e6e73]">{{ auth()->user()?->roles()->first()?->label ?? 'Staff' }}</span><span
                                class="mt-1 block text-[9px] font-medium uppercase tracking-wide text-[#06c]">Profil
                                &amp; akun</span></span>
                        <svg class="h-4 w-4 shrink-0 text-[#6e6e73] transition-transform"
                            :class="profileOpen ? 'rotate-180' : ''" viewBox="0 0 20 20" fill="currentColor"
                            aria-hidden="true">
                            <path fill-rule="evenodd"
                                d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                clip-rule="evenodd" />
                        </svg>
                    </button>
                    <div x-cloak x-show="profileOpen" x-transition.origin.bottom.left
                        @click.outside="profileOpen = false"
                        class="absolute bottom-full left-0 z-50 mb-2 w-full overflow-hidden rounded-xl border border-[#d2d2d7]/70 bg-white py-1 shadow-[0_8px_30px_rgba(0,0,0,.12)]">
                        <a href="{{ route('profile') }}" wire:navigate @click="profileOpen = false"
                            class="block px-4 py-2.5 text-xs text-[#1d1d1f] transition-colors hover:bg-[#f5f5f7]">Edit
                            Profile</a>
                        <div class="my-1 border-t border-[#d2d2d7]/60"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="block w-full px-4 py-2.5 text-left text-xs text-[#d70015] transition-colors hover:bg-[#f5f5f7]">Logout</button>
                        </form>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Admin Workspace -->
        <div class="flex min-h-screen min-w-0 flex-1 flex-col bg-[#f5f5f7] p-2 md:p-3">
            <header
                class="flex min-h-[76px] items-center justify-between gap-4 rounded-[20px] bg-white px-5 sm:px-8 lg:px-10">
                <div class="flex min-w-0 flex-1 items-center gap-3">
                    <label
                        class="flex max-w-[360px] flex-1 items-center gap-3 rounded-full bg-[#f5f5f7] px-4 py-3 text-[#6e6e73]">
                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8">
                            <circle cx="11" cy="11" r="7" />
                            <path d="m16 16 4 4" />
                        </svg>
                        <input type="search" placeholder="Cari menu atau pesanan"
                            class="w-full border-0 bg-transparent p-0 text-xs text-[#1d1d1f] outline-none placeholder:text-[#a1a1a6] focus:ring-0">
                    </label>
                </div>
                <div class="flex items-center gap-3 sm:gap-5">
                    <span class="hidden text-right sm:block"><span
                            class="block text-xs font-semibold">{{ auth()->user()?->name }}</span><span
                            class="text-[10px] text-[#86868b]">{{ auth()->user()?->roles()->first()?->label ?? 'Staff' }}</span></span>
                    <span
                        class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-[#f5f5f7] text-sm font-semibold text-[#1d1d1f]">{{ strtoupper(substr(auth()->user()?->name ?? 'H', 0, 1)) }}</span>
                </div>
            </header>

            <main class="w-full flex-1 px-3 py-5 sm:px-5 sm:py-6 lg:px-6 lg:py-7">
                @yield('content')
            </main>
        </div>
    </div>
    @livewireScripts
</body>

</html>
