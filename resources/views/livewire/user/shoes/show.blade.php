@extends('livewire.layouts.user')

@section('title', $shoe['name'] . ' — 3D Studio')

@section('content')
    <div x-data="shoeCustomizer(@js($shoe['defaults']))">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
            <!-- Left: Interactive 3D Shoe Stage -->
            <div class="lg:col-span-7 lg:sticky lg:top-20">
                <div class="relative rounded-3xl bg-[#f5f5f7] border border-[#d2d2d7]/60 overflow-hidden">
                    <!-- Top Studio Badge -->
                    <div class="absolute top-4 left-4 z-10 flex items-center gap-2">
                        <span
                            class="inline-flex items-center gap-1.5 rounded-full bg-white/90 backdrop-blur px-3 py-1 text-[11px] font-semibold uppercase tracking-wider text-[#1d1d1f] border border-[#d2d2d7]/60 shadow-sm">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#1d1d1f]"></span>
                            3D Studio
                        </span>
                        @if ($shoe['badge'])
                            <span class="rounded-full bg-[#1d1d1f] px-3 py-1 text-[11px] font-medium text-white">
                                {{ $shoe['badge'] }}
                            </span>
                        @endif
                    </div>

                    <!-- 3D Canvas Container -->
                    <div id="shoe-3d-canvas" class="w-full h-[380px] sm:h-[480px] cursor-grab active:cursor-grabbing">
                    </div>

                    <!-- Bottom 3D Controls Bar -->
                    <div
                        class="px-5 py-3.5 bg-white/80 backdrop-blur-md border-t border-[#d2d2d7]/50 flex flex-wrap items-center justify-between gap-3">
                        <p class="text-[12px] text-[#6e6e73]">
                            Drag to rotate 360&deg; &bull; Scroll to zoom
                        </p>
                        <div class="flex items-center gap-2">
                            <button type="button" @click="toggleAutoRotate()"
                                :class="autoRotate ? 'bg-[#1d1d1f] text-white' :
                                    'bg-[#f5f5f7] text-[#1d1d1f] hover:bg-[#e8e8ed]'"
                                class="rounded-full px-3.5 py-1 text-[12px] font-medium transition-colors border border-[#d2d2d7]/60">
                                <span x-text="autoRotate ? 'Auto-Rotate: On' : 'Auto-Rotate: Off'"></span>
                            </button>
                            <button type="button" @click="resetCamera()"
                                class="rounded-full bg-[#f5f5f7] px-3.5 py-1 text-[12px] font-medium text-[#1d1d1f] hover:bg-[#e8e8ed] transition-colors border border-[#d2d2d7]/60">
                                Reset View
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Live Part Color Summary Strip -->
                <div class="mt-4 grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <template x-for="part in parts" :key="part.key">
                        <button type="button" @click="activePart = part.key"
                            :class="activePart === part.key ? 'border-[#1d1d1f] bg-[#f5f5f7]' :
                                'border-[#d2d2d7]/60 bg-white hover:border-[#86868b]'"
                            class="flex items-center gap-2.5 rounded-2xl border p-3 text-left transition-all">
                            <span class="w-5 h-5 rounded-full border border-black/20 shrink-0"
                                :style="`background-color: ${colors[part.key]}`"></span>
                            <div class="min-w-0">
                                <p class="text-[11px] font-medium text-[#6e6e73]" x-text="part.label"></p>
                                <p class="text-[12px] font-semibold text-[#1d1d1f] uppercase truncate"
                                    x-text="colors[part.key]"></p>
                            </div>
                        </button>
                    </template>
                </div>
            </div>

            <!-- Right: Customizer Panel -->
            <div class="lg:col-span-5 space-y-7">
                <div class="border-b border-[#d2d2d7]/60 pb-6">
                    <p class="text-[12px] font-semibold uppercase tracking-wider text-[#6e6e73]">
                        {{ $shoe['category'] }}
                    </p>
                    <h1 class="mt-1 text-[32px] sm:text-[36px] font-semibold tracking-tight text-[#1d1d1f] leading-tight">
                        {{ $shoe['name'] }}
                    </h1>
                    <p class="mt-2 text-[20px] font-semibold text-[#1d1d1f]">
                        {{ $shoe['price'] }}
                    </p>
                    <p class="mt-3 text-[15px] leading-relaxed text-[#6e6e73]">
                        {{ $shoe['description'] }}
                    </p>
                </div>

                <!-- Step 1: Select Shoe Part -->
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <h2 class="text-[14px] font-semibold text-[#1d1d1f]">
                            1. Pilih Bagian Sepatu
                        </h2>
                        <button type="button" @click="resetColors()"
                            class="text-[12px] text-[#6e6e73] hover:text-[#1d1d1f] underline">
                            Reset Warna
                        </button>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                        <template x-for="part in parts" :key="part.key">
                            <button type="button" @click="activePart = part.key"
                                :class="activePart === part.key ? 'bg-[#1d1d1f] text-white border-[#1d1d1f]' :
                                    'bg-white text-[#1d1d1f] border-[#d2d2d7] hover:border-[#1d1d1f]'"
                                class="rounded-xl border px-3 py-2.5 text-[13px] font-medium transition-all text-center"
                                x-text="part.label"></button>
                        </template>
                    </div>
                </div>

                <!-- Step 2: Pick Color for Active Part -->
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <h2 class="text-[14px] font-semibold text-[#1d1d1f]">
                            2. Warna <span x-text="activePartLabel"></span>
                        </h2>
                        <label class="inline-flex items-center gap-2 text-[12px] text-[#6e6e73] cursor-pointer">
                            <span>Custom:</span>
                            <input type="color" :value="colors[activePart]"
                                @input="setPartColor(activePart, $event.target.value)"
                                class="w-7 h-7 rounded-lg border border-[#d2d2d7] cursor-pointer p-0 bg-transparent" />
                        </label>
                    </div>

                    <div class="grid grid-cols-4 sm:grid-cols-4 gap-3">
                        <template x-for="swatch in swatches" :key="swatch.hex">
                            <button type="button" @click="setPartColor(activePart, swatch.hex)"
                                :class="colors[activePart].toLowerCase() === swatch.hex.toLowerCase() ?
                                    'ring-2 ring-[#1d1d1f] ring-offset-2' : 'hover:scale-105'"
                                class="group flex flex-col items-center gap-1.5 rounded-2xl border border-[#d2d2d7]/70 p-2.5 bg-white transition-all">
                                <span class="w-8 h-8 rounded-full border border-black/15 shadow-inner"
                                    :style="`background-color: ${swatch.hex}`"></span>
                                <span class="text-[11px] font-medium text-[#1d1d1f]" x-text="swatch.name"></span>
                            </button>
                        </template>
                    </div>
                </div>

                <!-- Step 3: Size Selector -->
                <div>
                    <h2 class="text-[14px] font-semibold text-[#1d1d1f] mb-3">
                        3. Pilih Ukuran (EU)
                    </h2>
                    <div class="grid grid-cols-4 sm:grid-cols-7 gap-2">
                        <template x-for="s in sizes" :key="s">
                            <button type="button" @click="selectedSize = s"
                                :class="selectedSize === s ? 'bg-[#1d1d1f] text-white border-[#1d1d1f]' :
                                    'bg-white text-[#1d1d1f] border-[#d2d2d7] hover:border-[#1d1d1f]'"
                                class="rounded-xl border py-2.5 text-[13px] font-medium transition-all"
                                x-text="s"></button>
                        </template>
                    </div>
                </div>

                <!-- Order / Save CTA -->
                <div class="pt-2 space-y-3">
                    <button type="button" @click="orderConfirmed = true"
                        class="w-full rounded-xl bg-[#1d1d1f] px-6 py-4 text-[16px] font-medium text-white hover:bg-[#000000] active:scale-[0.99] transition-all shadow-sm">
                        Order Custom Pair &mdash; {{ $shoe['price'] }}
                    </button>

                    <div x-show="orderConfirmed" x-transition
                        class="rounded-2xl bg-[#f5f5f7] border border-[#1d1d1f]/20 p-4 text-[13px] text-[#1d1d1f]">
                        <p class="font-semibold">Custom design siap dipesan!</p>
                        <p class="mt-1 text-[#6e6e73]">
                            {{ $shoe['name'] }} (Size <span class="font-medium text-[#1d1d1f]"
                                x-text="selectedSize"></span>) &bull;
                            Badan <span class="font-mono" x-text="colors.body"></span>,
                            Lidah <span class="font-mono" x-text="colors.tongue"></span>,
                            Sol <span class="font-mono" x-text="colors.sole"></span>,
                            Tali <span class="font-mono" x-text="colors.laces"></span>.
                        </p>
                        @guest
                            <a href="{{ route('login') }}" class="mt-2 inline-block font-medium text-[#1d1d1f] underline">
                                Sign in untuk melanjutkan checkout &rarr;
                            </a>
                        @else
                            <a href="{{ route('user.orders.index') }}"
                                class="mt-2 inline-block font-medium text-[#1d1d1f] underline">
                                Lihat halaman pesanan &rarr;
                            </a>
                        @endguest
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Shoes -->
        <section class="mt-20 pt-12 border-t border-[#d2d2d7]/60">
            <h2 class="text-[24px] font-semibold tracking-tight text-[#1d1d1f] mb-6">
                Explore More Styles
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                @foreach ($relatedShoes as $item)
                    <a href="{{ route('shoes.show', $item['slug']) }}"
                        class="group rounded-3xl bg-[#f5f5f7] p-6 border border-[#d2d2d7]/40 hover:-translate-y-1 hover:shadow-md transition-all">
                        <span
                            class="text-[11px] font-semibold uppercase tracking-wider text-[#6e6e73]">{{ $item['category'] }}</span>
                        <h3 class="mt-1 text-[18px] font-semibold text-[#1d1d1f] group-hover:underline">
                            {{ $item['name'] }}</h3>
                        <p class="mt-1 text-[14px] text-[#6e6e73]">{{ $item['price'] }}</p>
                    </a>
                @endforeach
            </div>
        </section>
    </div>
@endsection
