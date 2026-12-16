<header class="sticky top-0 z-50 h-12 w-full border-b border-[#d2d2d7]/60 bg-white/80 backdrop-blur-xl">
    <div class="mx-auto flex h-full max-w-[1024px] items-center justify-between px-5">
        <a href="{{ route('home') }}"
            class="inline-flex items-center gap-2 text-[#1d1d1f] transition-opacity hover:opacity-75">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z" />
                <path d="M3 6h18M16 10a4 4 0 0 1-8 0" />
            </svg>
            <span class="text-[15px] font-semibold tracking-tight">{{ config('app.name', 'HayShoes') }}</span>
        </a>

        <nav class="hidden items-center gap-8 text-[12px] font-normal text-[#1d1d1f]/80 md:flex">
            <a href="{{ route('home') }}#collection"
                class="transition-colors hover:text-[#1d1d1f]">{{ __('Store') }}</a>
            <a href="{{ route('home') }}#featured"
                class="transition-colors hover:text-[#1d1d1f]">{{ __('New Arrivals') }}</a>
            <a href="{{ route('home') }}#highlights"
                class="transition-colors hover:text-[#1d1d1f]">{{ __('Why HayShoes') }}</a>
        </nav>

        <div class="flex items-center gap-3 text-[12px]">
            <!-- Language Switcher (ID / EN) -->
            <div
                class="inline-flex items-center rounded-full border border-[#d2d2d7]/80 bg-[#f5f5f7] p-0.5 text-[11px] font-medium">
                <a href="{{ route('locale.switch', 'id') }}"
                    class="rounded-full px-2 py-0.5 transition-colors {{ app()->getLocale() === 'id' ? 'bg-[#1d1d1f] text-white' : 'text-[#6e6e73] hover:text-[#1d1d1f]' }}">
                    ID
                </a>
                <a href="{{ route('locale.switch', 'en') }}"
                    class="rounded-full px-2 py-0.5 transition-colors {{ app()->getLocale() === 'en' ? 'bg-[#1d1d1f] text-white' : 'text-[#6e6e73] hover:text-[#1d1d1f]' }}">
                    EN
                </a>
            </div>

            @auth
                @php
                    $avatarColors = [
                        '#2563eb',
                        '#7c3aed',
                        '#db2777',
                        '#ea580c',
                        '#059669',
                        '#0891b2',
                        '#c026d3',
                        '#4f46e5',
                    ];
                    $avatarColor = $avatarColors[crc32((string) auth()->id()) % count($avatarColors)];
                    $cartCount = count(session('cart', []));
                @endphp

                <x-dropdown align="right" width="56">
                    <x-slot name="trigger">
                        <button type="button"
                            class="inline-flex items-center gap-2 rounded-full py-1 pl-1 pr-2 text-[#1d1d1f]/80 transition-colors hover:bg-[#f5f5f7] hover:text-[#1d1d1f]"
                            aria-haspopup="true">
                            @if (auth()->user()->photo_path)
                                <img src="{{ asset('storage/' . auth()->user()->photo_path) }}"
                                    class="h-8 w-8 rounded-full object-cover" alt="Foto profil">
                            @else
                                <span
                                    class="flex h-8 w-8 items-center justify-center rounded-full text-sm font-medium text-white"
                                    style="background-color: {{ $avatarColor }}"
                                    aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 2)) }}</span>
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
                            {{ __('Dashboard') }}
                        </a>
                        <a href="{{ route('user.cart.index') }}" wire:navigate
                            class="flex w-full items-center justify-between px-4 py-2 text-left text-sm text-[#1d1d1f] transition-colors hover:bg-[#f5f5f7]">
                            <span>{{ __('Cart') }}</span>
                            @if ($cartCount > 0)
                                <span
                                    class="rounded-full bg-[#1d1d1f] px-2 py-0.5 text-[11px] font-medium text-white">{{ $cartCount }}</span>
                            @endif
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="block w-full px-4 py-2 text-left text-sm text-[#1d1d1f] transition-colors hover:bg-[#f5f5f7]">
                                {{ __('Sign Out') }}
                            </button>
                        </form>
                    </x-slot>
                </x-dropdown>
            @else
                @if (Route::has('login'))
                    <a href="{{ route('login') }}" class="text-[#1d1d1f]/80 transition-colors hover:text-[#1d1d1f]">
                        {{ __('Sign In') }}
                    </a>
                @endif
                @if (Route::has('register'))
                    <a href="{{ route('register') }}"
                        class="rounded-full bg-[#1d1d1f] px-3.5 py-1 font-medium text-white transition-colors hover:bg-[#000000]">
                        {{ __('Create Account') }}
                    </a>
                @endif
            @endauth
        </div>
    </div>
</header>
