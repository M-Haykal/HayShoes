@extends('livewire.layouts.user')

@section('title', __('Shopping Cart'))

@section('content')
    <div class="mx-auto max-w-[1024px] px-5 py-10 sm:py-14">
        <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#6e6e73]">{{ __('Shopping Cart') }}</p>
                <h1 class="mt-2 text-3xl font-semibold tracking-tight">{{ __('Your Bag') }}</h1>
                <p class="mt-2 text-sm text-[#6e6e73]">{{ __('Review your selected and custom 3D shoes before checkout.') }}</p>
            </div>
            <a href="{{ route('home') }}#collection"
                class="inline-flex items-center justify-center rounded-full border border-[#d2d2d7] bg-white px-5 py-2.5 text-sm font-medium text-[#1d1d1f] transition hover:bg-[#f5f5f7]">
                {{ __('Continue Shopping') }}
            </a>
        </div>

        @if (session('status'))
            <div class="mb-6 rounded-2xl border border-[#248a3d]/20 bg-[#e8f8ed] px-4 py-3 text-sm font-medium text-[#1e7e34]">
                {{ session('status') }}
            </div>
        @endif

        @if (empty($items))
            <div class="rounded-3xl border border-[#d2d2d7]/60 bg-[#f5f5f7] p-10 text-center">
                <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-white text-[#1d1d1f] shadow-sm">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                    </svg>
                </div>
                <h2 class="text-xl font-semibold text-[#1d1d1f]">{{ __('Your cart is empty.') }}</h2>
                <p class="mt-2 text-sm text-[#6e6e73]">{{ __('Browse our collection and customize your favorite pair in 3D.') }}</p>
                <a href="{{ route('home') }}#collection"
                    class="mt-6 inline-flex rounded-full bg-[#1d1d1f] px-6 py-2.5 text-sm font-medium text-white transition hover:bg-black">
                    {{ __('Browse Shoes') }}
                </a>
            </div>
        @else
            <div class="space-y-4">
                @foreach ($items as $index => $item)
                    <div class="flex flex-col justify-between gap-4 rounded-3xl border border-[#d2d2d7]/60 bg-white p-6 shadow-sm sm:flex-row sm:items-center">
                        <div>
                            <h2 class="text-lg font-semibold text-[#1d1d1f]">
                                <a href="{{ route('shoes.show', $item['slug']) }}" class="hover:underline">
                                    {{ $item['name'] }}
                                </a>
                            </h2>
                            <p class="mt-1 text-sm text-[#6e6e73]">
                                {{ __('Size') }} {{ $item['size'] }} &bull; {{ $item['price'] }}
                            </p>
                            @if (!empty($item['body']))
                                <div class="mt-3 flex flex-wrap items-center gap-3 text-xs text-[#6e6e73]">
                                    <span class="inline-flex items-center gap-1.5">
                                        <span class="h-3 w-3 rounded-full border border-black/15" style="background-color: {{ $item['body'] }}"></span>
                                        Badan
                                    </span>
                                    <span class="inline-flex items-center gap-1.5">
                                        <span class="h-3 w-3 rounded-full border border-black/15" style="background-color: {{ $item['tongue'] ?? '#1d1d1f' }}"></span>
                                        Lidah
                                    </span>
                                    <span class="inline-flex items-center gap-1.5">
                                        <span class="h-3 w-3 rounded-full border border-black/15" style="background-color: {{ $item['sole'] ?? '#ffffff' }}"></span>
                                        Sol
                                    </span>
                                    <span class="inline-flex items-center gap-1.5">
                                        <span class="h-3 w-3 rounded-full border border-black/15" style="background-color: {{ $item['laces'] ?? '#ffffff' }}"></span>
                                        Tali
                                    </span>
                                </div>
                            @endif
                        </div>

                        <div class="flex items-center gap-4">
                            <span class="text-base font-semibold text-[#1d1d1f]">{{ $item['price'] }}</span>
                            <form method="POST" action="{{ route('user.cart.destroy', $index) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="rounded-full border border-[#d2d2d7] px-4 py-1.5 text-xs font-medium text-[#1d1d1f] transition hover:bg-[#f5f5f7]">
                                    {{ __('Remove') }}
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach

                <div class="flex justify-end pt-4">
                    <a href="{{ route('user.orders.index') }}"
                        class="rounded-full bg-[#1d1d1f] px-6 py-3 text-sm font-medium text-white transition hover:bg-black">
                        {{ __('Proceed to Orders') }} &rarr;
                    </a>
                </div>
            </div>
        @endif
    </div>
@endsection
