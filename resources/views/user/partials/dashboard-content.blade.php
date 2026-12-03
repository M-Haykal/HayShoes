<div class="mx-auto max-w-[1024px] space-y-8 px-5 py-20">
    <!-- Personal Greeting -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-[#d2d2d7]/60 pb-6">
        <div>
            <p class="text-[12px] font-semibold uppercase tracking-wider text-[#6e6e73]">HayShoes Account</p>
            <h1 class="mt-1 text-[32px] font-semibold tracking-tight text-[#1d1d1f]">
                Welcome back, {{ auth()->user()?->name ?? 'Guest' }}.
            </h1>
        </div>
        <a href="{{ route('home') }}#collection" class="inline-flex items-center justify-center rounded-full bg-[#1d1d1f] px-5 py-2 text-[13px] font-medium text-white hover:bg-[#000000] transition-colors">
            Shop New Arrivals
        </a>
    </div>

    <!-- Active Order Highlight -->
    <div class="rounded-3xl bg-white p-7 border border-[#d2d2d7]/50 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-[#e8f8ed] px-3 py-1 text-[11px] font-medium text-[#1e7e34]">
                    On the way
                </span>
                <h2 class="mt-3 text-[20px] font-semibold text-[#1d1d1f]">HayShoes Air Pro — Size 42</h2>
                <p class="mt-1 text-[14px] text-[#6e6e73]">Order #HS-2041 &bull; Estimated delivery tomorrow</p>
            </div>
            <a href="{{ route('user.orders.index') }}" class="text-[14px] font-medium text-[#1d1d1f] hover:underline">
                Track Order &rsaquo;
            </a>
        </div>
    </div>

    <!-- Saved Shoes / Wishlist Preview -->
    <div>
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-[20px] font-semibold tracking-tight text-[#1d1d1f]">Saved for Later</h2>
            <a href="{{ route('home') }}#collection" class="text-[13px] text-[#1d1d1f] hover:underline">Explore all &rsaquo;</a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div class="rounded-2xl bg-white p-6 border border-[#d2d2d7]/50 flex items-center justify-between">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-[#6e6e73]">Lifestyle</p>
                    <h3 class="mt-1 text-[17px] font-semibold text-[#1d1d1f]">HayShoes Studio Low</h3>
                    <p class="mt-1 text-[14px] text-[#6e6e73]">Rp 1.499.000</p>
                </div>
                <a href="{{ route('home') }}#collection" class="rounded-full bg-[#f5f5f7] px-4 py-1.5 text-[13px] font-medium text-[#1d1d1f] hover:bg-[#e8e8ed] transition-colors">
                    View
                </a>
            </div>

            <div class="rounded-2xl bg-white p-6 border border-[#d2d2d7]/50 flex items-center justify-between">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-[#6e6e73]">Running</p>
                    <h3 class="mt-1 text-[17px] font-semibold text-[#1d1d1f]">HayShoes Apex Carbon</h3>
                    <p class="mt-1 text-[14px] text-[#6e6e73]">Rp 2.799.000</p>
                </div>
                <a href="{{ route('home') }}#collection" class="rounded-full bg-[#f5f5f7] px-4 py-1.5 text-[13px] font-medium text-[#1d1d1f] hover:bg-[#e8e8ed] transition-colors">
                    View
                </a>
            </div>
        </div>
    </div>
</div>
