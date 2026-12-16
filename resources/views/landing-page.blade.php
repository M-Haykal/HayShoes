<x-cust-layout>
    <!-- Hero Section -->
    <section id="featured" class="bg-[#fbfbfd] border-b border-[#d2d2d7]/40 pt-16 pb-20 px-5 text-center">
        <div class="max-w-[820px] mx-auto">
            <span class="inline-block text-[12px] font-semibold uppercase tracking-widest text-[#bf4800]">
                {{ __('New Season') }}
            </span>
            <h1 class="mt-3 text-[40px] sm:text-[56px] font-semibold tracking-tight text-[#1d1d1f] leading-[1.08]">
                HayShoes Air Pro.
            </h1>
            <p class="mt-4 text-[19px] sm:text-[22px] text-[#6e6e73] font-normal leading-snug max-w-[600px] mx-auto">
                {{ __('Featherlight cushioning. Sculpted silhouette. Engineered for every stride you take.') }}
            </p>
            <div class="mt-7 flex items-center justify-center gap-5">
                <a href="#collection"
                    class="rounded-full bg-[#1d1d1f] px-6 py-2.5 text-[15px] font-medium text-white hover:bg-[#000000] transition-colors">
                    {{ __('Shop Collection') }}
                </a>
                <a href="{{ route('shoes.show', 'hayshoes-air-pro') }}"
                    class="text-[15px] font-medium text-[#1d1d1f] hover:underline">
                    {{ __('Customize in 3D') }} &rsaquo;
                </a>
            </div>

            <!-- Minimalist Hero Showcase Card -->
            <div
                class="mt-12 rounded-3xl bg-gradient-to-b from-[#f5f5f7] to-[#e8e8ed]/60 p-10 sm:p-14 border border-[#d2d2d7]/50 shadow-sm">
                <div class="mx-auto max-w-[360px] aspect-[16/9] flex items-center justify-center">
                    <svg class="w-full h-full text-[#1d1d1f]" viewBox="0 0 240 120" fill="none"
                        xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path
                            d="M26 84C26 84 44 86 78 86C116 86 156 88 206 86C216 85.5 222 79 220 71C218 63 206 60 192 58C168 54 148 44 128 28C123 24 117 26 114 31C106 43 92 49 76 47C63 45 54 38 48 34C43 31 37 33 34 38C28 49 23 68 26 84Z"
                            fill="#1d1d1f" fill-opacity="0.08" stroke="#1d1d1f" stroke-width="2.5"
                            stroke-linejoin="round" />
                        <path
                            d="M25 89H216C219 89 221 91.5 220 94.5C218.5 98.5 213 101 205 101H34C27 101 23 97 23 92C23 90.3 24 89 25 89Z"
                            fill="#1d1d1f" fill-opacity="0.18" stroke="#1d1d1f" stroke-width="2" />
                        <path d="M98 46L112 58M112 40L124 52" stroke="#1d1d1f" stroke-width="2"
                            stroke-linecap="round" />
                    </svg>
                </div>
                <p class="mt-4 text-[13px] font-medium text-[#6e6e73]">
                    {{ __('Starting at Rp 1.899.000') }} &bull; {{ __('Available in 4 signature finishes') }}
                </p>
            </div>
        </div>
    </section>

    <!-- Shoe Catalog Section -->
    @php
        $shoes = $shoes ?? \App\Http\Controllers\ShoeController::catalog();
    @endphp

    <section id="collection" class="py-20 px-5 max-w-[1024px] mx-auto" x-data="{ activeCategory: 'All' }">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-6 mb-10">
            <div>
                <h2 class="text-[32px] sm:text-[40px] font-semibold tracking-tight text-[#1d1d1f] leading-tight">
                    {{ __('The Collection.') }}
                </h2>
                <p class="mt-2 text-[17px] text-[#6e6e73]">
                    {{ __('Take a closer look at every pair in the lineup.') }}
                </p>
            </div>

            <!-- Category Filter Pills -->
            <div class="inline-flex flex-wrap items-center gap-2 bg-[#f5f5f7] p-1.5 rounded-full">
                @foreach (['All', 'Running', 'Lifestyle', 'Basketball'] as $category)
                    <button type="button" @click="activeCategory = '{{ $category }}'"
                        :class="activeCategory === '{{ $category }}' ? 'bg-white text-[#1d1d1f] shadow-sm' :
                            'text-[#6e6e73] hover:text-[#1d1d1f]'"
                        class="px-4 py-1.5 rounded-full text-[13px] font-medium transition-all">
                        {{ __($category) }}
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Product Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($shoes as $shoe)
                <article x-show="activeCategory === 'All' || activeCategory === '{{ $shoe['category'] }}'"
                    x-transition.opacity.duration.200ms
                    class="group flex flex-col justify-between rounded-3xl bg-[#f5f5f7] p-7 border border-[#d2d2d7]/40 hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                    <div>
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-semibold uppercase tracking-wider text-[#6e6e73]">
                                {{ $shoe['category'] }}
                            </span>
                            @if ($shoe['badge'])
                                <span class="text-[11px] font-semibold text-[#bf4800]">
                                    {{ $shoe['badge'] }}
                                </span>
                            @endif
                        </div>

                        <h3 class="mt-2 text-[22px] font-semibold tracking-tight text-[#1d1d1f]">
                            <a href="{{ route('shoes.show', $shoe['slug']) }}" class="hover:underline">
                                {{ $shoe['name'] }}
                            </a>
                        </h3>
                        <p class="mt-1.5 text-[14px] text-[#6e6e73] leading-relaxed">
                            {{ $shoe['tagline'] }}
                        </p>

                        <!-- Minimalist Shoe Illustration -->
                        <a href="{{ route('shoes.show', $shoe['slug']) }}"
                            class="my-8 flex items-center justify-center h-28 rounded-2xl bg-white/80 border border-[#d2d2d7]/30">
                            <svg class="w-36 h-20 text-[#1d1d1f] group-hover:scale-105 transition-transform duration-300"
                                viewBox="0 0 180 90" fill="none" xmlns="http://www.w3.org/2000/svg"
                                aria-hidden="true">
                                <path
                                    d="M20 63C20 63 34 65 60 65C88 65 118 66 155 64C162 63.5 167 59 165 53C163 47 154 45 144 43C126 40 111 33 96 21C92 18 88 20 85 23C79 32 69 37 57 35C47 34 40 28 36 25C32 23 28 25 26 28C21 37 18 51 20 63Z"
                                    fill="#1d1d1f" fill-opacity="0.06" stroke="#1d1d1f" stroke-width="2"
                                    stroke-linejoin="round" />
                                <path
                                    d="M19 67H162C164 67 166 69 165 71C164 74 160 76 154 76H26C21 76 18 73 18 69.5C18 68 18.5 67 19 67Z"
                                    fill="#1d1d1f" fill-opacity="0.16" stroke="#1d1d1f" stroke-width="1.6" />
                            </svg>
                        </a>
                    </div>

                    <div>
                        <!-- Color Dots -->
                        <div class="flex items-center gap-1.5 mb-4">
                            @foreach ($shoe['colors'] as $color)
                                <span class="w-3 h-3 rounded-full border border-black/15"
                                    style="background-color: {{ $color }};"></span>
                            @endforeach
                        </div>

                        <div class="flex items-center justify-between pt-3 border-t border-[#d2d2d7]/60">
                            <span class="text-[15px] font-semibold text-[#1d1d1f]">
                                {{ $shoe['price'] }}
                            </span>
                            <a href="{{ route('shoes.show', $shoe['slug']) }}"
                                class="rounded-full bg-[#1d1d1f] px-4 py-1.5 text-[13px] font-medium text-white hover:bg-[#000000] transition-colors">
                                {{ __('Customize 3D') }}
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <!-- Apple Store Style Highlights -->
    <section id="highlights" class="bg-[#f5f5f7] border-t border-[#d2d2d7]/60 py-16 px-5">
        <div class="max-w-[1024px] mx-auto grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="rounded-2xl bg-white p-7 border border-[#d2d2d7]/40">
                <div
                    class="w-10 h-10 rounded-full bg-[#1d1d1f]/10 text-[#1d1d1f] flex items-center justify-center mb-4">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" />
                    </svg>
                </div>
                <h3 class="text-[18px] font-semibold text-[#1d1d1f]">{{ __('Free Express Delivery') }}</h3>
                <p class="mt-2 text-[14px] text-[#6e6e73] leading-relaxed">
                    {{ __('Fast, tracked shipping straight to your door on every HayShoes order.') }}
                </p>
            </div>

            <div class="rounded-2xl bg-white p-7 border border-[#d2d2d7]/40">
                <div
                    class="w-10 h-10 rounded-full bg-[#1d1d1f]/10 text-[#1d1d1f] flex items-center justify-center mb-4">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                    </svg>
                </div>
                <h3 class="text-[18px] font-semibold text-[#1d1d1f]">{{ __('100% Authentic') }}</h3>
                <p class="mt-2 text-[14px] text-[#6e6e73] leading-relaxed">
                    {{ __('Every pair is crafted and verified directly by HayShoes quality control.') }}
                </p>
            </div>

            <div class="rounded-2xl bg-white p-7 border border-[#d2d2d7]/40">
                <div
                    class="w-10 h-10 rounded-full bg-[#1d1d1f]/10 text-[#1d1d1f] flex items-center justify-center mb-4">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                    </svg>
                </div>
                <h3 class="text-[18px] font-semibold text-[#1d1d1f]">{{ __('30-Day Easy Returns') }}</h3>
                <p class="mt-2 text-[14px] text-[#6e6e73] leading-relaxed">
                    {{ __('Wrong size? Exchange or return effortlessly within 30 days of delivery.') }}
                </p>
            </div>
        </div>
    </section>
</x-cust-layout>
