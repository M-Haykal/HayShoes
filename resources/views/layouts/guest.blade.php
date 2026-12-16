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

<body
    class="min-h-screen lg:h-screen lg:overflow-hidden bg-[#fbfbfd] text-[#1d1d1f] antialiased selection:bg-[#1d1d1f]/15 selection:text-[#1d1d1f]"
    style="font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Display', 'SF Pro Text', 'Inter', 'Helvetica Neue', Arial, sans-serif;">
    <div class="min-h-screen lg:h-screen w-full grid grid-cols-1 lg:grid-cols-2">
        <!-- Left Column: Full-Height Auth Form -->
        <div
            class="flex min-h-screen lg:min-h-0 lg:h-full lg:overflow-y-auto flex-col justify-between bg-[#fbfbfd] px-6 py-5 sm:px-12 lg:px-16 xl:px-24">
            <div>
                <a href="{{ route('home') }}"
                    class="inline-flex items-center gap-2 text-[14px] font-medium text-[#6e6e73] hover:text-[#1d1d1f] transition-colors">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z" />
                        <path d="M3 6h18M16 10a4 4 0 0 1-8 0" />
                    </svg>
                    <span>{{ config('app.name', 'HayShoes') }}</span>
                </a>
            </div>

            <div class="my-auto py-4 w-full max-w-[380px] mx-auto">
                {{ $slot }}
            </div>

            <div class="text-center text-[11px] text-[#86868b]">
                &copy; {{ date('Y') }} {{ config('app.name', 'HayShoes') }}. All rights reserved.
            </div>
        </div>

        <!-- Right Column: Full-Height Visual Showcase Panel -->
        <div
            class="hidden lg:flex relative h-full overflow-hidden bg-gradient-to-b from-[#3a3a3c] via-[#1d1d1f] to-[#0a0a0c] flex-col justify-between p-12 text-white">
            <!-- Atmospheric Monochrome Illustration -->
            <svg class="absolute inset-0 w-full h-full object-cover pointer-events-none" viewBox="0 0 500 600"
                preserveAspectRatio="xMidYMid slice" fill="none" xmlns="http://www.w3.org/2000/svg"
                aria-hidden="true">
                <defs>
                    <linearGradient id="skyGrad" x1="250" y1="0" x2="250" y2="380"
                        gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#2c2c2e" />
                        <stop offset="55%" stop-color="#6e6e73" />
                        <stop offset="100%" stop-color="#d2d2d7" />
                    </linearGradient>
                    <radialGradient id="moonGlow" cx="0.3" cy="0.38" r="0.32">
                        <stop offset="0%" stop-color="#ffffff" stop-opacity="0.95" />
                        <stop offset="60%" stop-color="#f5f5f7" stop-opacity="0.35" />
                        <stop offset="100%" stop-color="#ffffff" stop-opacity="0" />
                    </radialGradient>
                    <linearGradient id="cliffGrad" x1="150" y1="260" x2="480" y2="520"
                        gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#e5e5ea" />
                        <stop offset="100%" stop-color="#8e8e93" />
                    </linearGradient>
                </defs>

                <!-- Sky -->
                <rect width="500" height="600" fill="url(#skyGrad)" />

                <!-- Soft Sun/Moon -->
                <circle cx="140" cy="220" r="110" fill="url(#moonGlow)" />
                <circle cx="140" cy="220" r="46" fill="#ffffff" fill-opacity="0.92" />

                <!-- Distant Horizon Mountains -->
                <path d="M0 320 L110 275 L220 315 L360 255 L500 305 L500 420 L0 420 Z" fill="#2c2c2e"
                    fill-opacity="0.55" />
                <path d="M0 350 L150 325 L290 360 L500 315 L500 460 L0 460 Z" fill="#1d1d1f" fill-opacity="0.7" />

                <!-- Sculpted Cliff / Sneaker Studio Pedestal -->
                <path d="M120 315 Q260 295 500 305 L500 520 Q310 470 180 390 Q115 350 120 315 Z"
                    fill="url(#cliffGrad)" />
                <path d="M235 388 Q360 400 500 455 L500 600 L260 600 Q245 480 235 388 Z" fill="#1d1d1f" />

                <!-- Minimalist Sneaker Silhouette on the Horizon -->
                <g transform="translate(230, 235) rotate(-8)">
                    <path
                        d="M12 62 C12 62 32 64 68 64 C105 64 142 66 188 64 C198 63.5 204 57 202 49 C200 41 188 38 174 36 C150 32 130 22 110 7 C105 3 99 5 96 10 C88 22 74 28 58 26 C45 24 36 17 30 13 C25 10 19 12 16 17 C10 28 7 46 12 62 Z"
                        fill="#1d1d1f" stroke="#ffffff" stroke-width="2" stroke-linejoin="round" />
                    <path
                        d="M11 67 H198 C201 67 203 69.5 202 72.5 C200.5 76.5 195 79 187 79 H20 C13 79 9 75 9 70 C9 68.3 10 67 11 67 Z"
                        fill="#ffffff" />
                </g>

                <!-- Foreground Mist -->
                <path d="M0 440 Q180 415 340 465 T500 490 L500 600 L0 600 Z" fill="#1d1d1f" fill-opacity="0.82" />
            </svg>

            <!-- Top Brand Pill -->
            <div class="relative z-10 flex items-center justify-between">
                <span
                    class="inline-flex items-center gap-1.5 rounded-full bg-white/15 backdrop-blur-md px-3.5 py-1.5 text-[12px] font-medium tracking-wide text-white border border-white/15">
                    HayShoes Studio
                </span>
            </div>

            <!-- Bottom Caption -->
            <div class="relative z-10 mt-auto">
                <p class="text-[24px] font-medium leading-snug tracking-tight text-white/95 max-w-[340px]">
                    Finally, your stride and style in one place.
                </p>
                <div class="mt-5 flex items-center gap-2">
                    <span class="h-1.5 w-7 rounded-full bg-white"></span>
                    <span class="h-1.5 w-1.5 rounded-full bg-white/40"></span>
                    <span class="h-1.5 w-1.5 rounded-full bg-white/40"></span>
                </div>
            </div>
        </div>
    </div>

    @livewireScripts
</body>

</html>
