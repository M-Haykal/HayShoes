<div class="w-full space-y-5 sm:space-y-6">
    <section class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div><p class="text-[10px] font-semibold uppercase tracking-[.19em] text-[#85858a]">{{ $roleLabel }} workspace</p><h2 class="mt-2 text-3xl font-semibold tracking-[-.045em] sm:text-[38px]">Dashboard</h2><p class="mt-1.5 text-sm text-[#88888d]">Halo, {{ auth()->user()->name }}. Ringkasan aktivitas HayShoes hari ini.</p></div>
        <a href="{{ route('home') }}" wire:navigate class="inline-flex h-10 items-center justify-center rounded-full bg-[#176b4d] px-5 text-xs font-semibold text-white transition hover:bg-[#10583e]">Lihat storefront <span class="ml-2">↗</span></a>
    </section>

    <section class="grid w-full grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($metrics as $index => $metric)
            <article class="{{ $index === 0 ? 'bg-[#1d1d1f] text-white' : 'bg-white text-[#1d1d1f]' }} rounded-[20px] p-5 shadow-[0_2px_8px_rgba(0,0,0,.025)] lg:p-6">
                <div class="flex items-start justify-between gap-3"><p class="text-xs {{ $index === 0 ? 'text-white/80' : 'text-[#252529]' }}">{{ $metric['label'] }}</p><span class="inline-flex h-7 w-7 items-center justify-center rounded-full {{ $index === 0 ? 'border border-white/60' : 'border border-[#d6d6d3]' }} text-sm">↗</span></div>
                <p class="mt-4 text-4xl font-medium tracking-[-.05em]">{{ number_format($metric['value']) }}</p><p class="mt-2 text-[10px] {{ $index === 0 ? 'text-white/75' : 'text-[#85858a]' }}">{{ $metric['note'] }}</p>
            </article>
        @endforeach
    </section>

    <section class="grid w-full gap-3 xl:grid-cols-12">
        <article class="rounded-[20px] bg-white p-5 xl:col-span-5 lg:p-6">
            <div class="flex items-start justify-between border-b border-[#f0f0ef] pb-4"><div><h3 class="text-sm font-semibold tracking-tight">Ringkasan aktivitas</h3><p class="mt-1 text-[11px] text-[#8b8b90]">Pesanan terbaru di workspace Anda</p></div><span class="text-[10px] text-[#6e6e73]">{{ $recentOrders->count() }} terbaru</span></div>
            <div class="mt-5 space-y-2.5">
                @forelse ($recentOrders as $order)
                    <div class="flex items-center justify-between gap-3 border-b border-[#f0f0ef] py-3 last:border-0"><div class="min-w-0"><p class="truncate text-xs font-medium">{{ $order->order_number }}</p><p class="mt-1 text-[10px] text-[#8b8b90]">{{ \Illuminate\Support\Carbon::parse($order->created_at)->format('d M Y · H:i') }}</p></div><div class="flex items-center gap-3"><span class="rounded-full bg-[#e7f3ed] px-2.5 py-1 text-[9px] font-medium capitalize text-[#176b4d]">{{ $order->status }}</span><span class="hidden text-xs font-medium sm:block">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span></div></div>
                @empty
                    <div class="flex min-h-36 items-center text-sm text-[#8b8b90]">Belum ada aktivitas pesanan.</div>
                @endforelse
            </div>
            @if (auth()->user()->hasPermission('manage_customer_orders'))<a wire:navigate href="{{ route('admin.orders') }}" class="mt-4 inline-flex text-xs font-semibold text-[#176b4d]">Buka semua pesanan <span class="ml-1">→</span></a>@endif
        </article>

        <article class="flex flex-col rounded-[20px] bg-white p-5 xl:col-span-3 lg:p-6">
            <div class="border-b border-[#f0f0ef] pb-4"><h3 class="text-sm font-semibold tracking-tight">Pintasan kerja</h3><p class="mt-1 text-[11px] text-[#8b8b90]">Menu sesuai akses role</p></div>
            <div class="mt-3 divide-y divide-[#f0f0ef]">
                @php($shortcuts = [
                    ['permission' => 'manage_inventory', 'route' => 'admin.inventory', 'label' => 'Periksa inventori', 'hint' => 'Stok dan ukuran'],
                    ['permission' => 'manage_production', 'route' => 'admin.production', 'label' => 'Antrean produksi', 'hint' => 'Pesanan aktif'],
                    ['permission' => 'manage_promo_banners', 'route' => 'admin.promotions', 'label' => 'Kelola promosi', 'hint' => 'Banner storefront'],
                    ['permission' => 'manage_staff_roles', 'route' => 'admin.staff', 'label' => 'Atur akses staff', 'hint' => 'Pengguna dan role'],
                ])
                @foreach ($shortcuts as $shortcut)
                    @if (auth()->user()->hasPermission($shortcut['permission']))<a wire:navigate href="{{ route($shortcut['route']) }}" class="flex items-center justify-between py-3 transition hover:text-[#176b4d]"><span><span class="block text-xs font-medium">{{ $shortcut['label'] }}</span><span class="mt-1 block text-[10px] text-[#8b8b90]">{{ $shortcut['hint'] }}</span></span><span class="text-sm text-[#176b4d]">↗</span></a>@endif
                @endforeach
                @if ($role === 'admin')<div class="py-3"><span class="block text-xs font-medium">Tim HayShoes</span><span class="mt-1 block text-[10px] text-[#8b8b90]">Warehouse · Production · Customer service · Marketing</span></div>@endif
            </div>
        </article>

        <article class="relative flex min-h-[250px] flex-col justify-between overflow-hidden rounded-[20px] bg-[#1d1d1f] p-5 text-white xl:col-span-4 lg:p-6">
            <div class="absolute -right-16 -top-20 h-64 w-64 rounded-full border-[28px] border-white/[.045]"></div><div class="absolute -right-4 -top-8 h-48 w-48 rounded-full border-[18px] border-white/[.04]"></div>
            <div class="relative"><p class="text-[10px] font-semibold uppercase tracking-[.18em] text-white/60">HayShoes workspace</p><h3 class="mt-3 text-xl font-semibold leading-tight tracking-[-.035em]">Kerja tim, satu langkah lebih rapi.</h3><p class="mt-2 text-xs leading-5 text-white/65">Pilih menu samping untuk area kerja role Anda.</p></div>
            <a href="{{ route('home') }}" wire:navigate class="relative mt-6 inline-flex w-fit items-center rounded-full bg-white px-4 py-2.5 text-xs font-semibold text-[#1d1d1f]">Jelajahi toko <span class="ml-2">→</span></a>
        </article>
    </section>
</div>
