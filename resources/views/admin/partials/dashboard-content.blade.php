@php
    $stats = [
        ['label' => 'Monthly Revenue', 'value' => 'Rp 148.500.000', 'change' => '+14.2%'],
        ['label' => 'Active Orders', 'value' => '42', 'change' => '+6 today'],
        ['label' => 'Shoe Models', 'value' => '24', 'change' => '3 low stock'],
        ['label' => 'Customers', 'value' => '1,284', 'change' => '+38 this week'],
    ];
@endphp

<div class="space-y-6">
    <!-- KPI Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach ($stats as $stat)
            <div class="rounded-2xl bg-white p-5 border border-[#d2d2d7]/50 shadow-sm">
                <p class="text-[12px] font-medium text-[#6e6e73]">{{ $stat['label'] }}</p>
                <p class="mt-2 text-[24px] font-semibold tracking-tight text-[#1d1d1f]">{{ $stat['value'] }}</p>
                <p class="mt-1 text-[12px] font-medium text-[#248a3d]">{{ $stat['change'] }}</p>
            </div>
        @endforeach
    </div>

    <!-- Recent Orders Table -->
    <div class="rounded-2xl bg-white border border-[#d2d2d7]/50 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-[#d2d2d7]/50 flex items-center justify-between">
            <div>
                <h2 class="text-[16px] font-semibold text-[#1d1d1f]">Recent Orders</h2>
                <p class="text-[12px] text-[#6e6e73]">Latest customer purchases across the store.</p>
            </div>
            <a href="{{ route('admin.products.index') }}" class="rounded-full bg-[#1d1d1f] px-4 py-1.5 text-[12px] font-medium text-white hover:bg-[#000000] transition-colors">
                Manage Shoes
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-[13px]">
                <thead class="bg-[#f5f5f7] text-[#6e6e73] text-[11px] uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-3 font-medium">Order ID</th>
                        <th class="px-6 py-3 font-medium">Customer</th>
                        <th class="px-6 py-3 font-medium">Shoe</th>
                        <th class="px-6 py-3 font-medium">Total</th>
                        <th class="px-6 py-3 font-medium">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#d2d2d7]/40">
                    <tr>
                        <td class="px-6 py-3.5 font-medium text-[#1d1d1f]">#HS-2041</td>
                        <td class="px-6 py-3.5 text-[#6e6e73]">Rafi Pratama</td>
                        <td class="px-6 py-3.5 text-[#1d1d1f]">HayShoes Air Pro (42)</td>
                        <td class="px-6 py-3.5 font-medium">Rp 1.899.000</td>
                        <td class="px-6 py-3.5"><span class="rounded-full bg-[#e8f8ed] px-2.5 py-0.5 text-[11px] font-medium text-[#1e7e34]">Shipped</span></td>
                    </tr>
                    <tr>
                        <td class="px-6 py-3.5 font-medium text-[#1d1d1f]">#HS-2040</td>
                        <td class="px-6 py-3.5 text-[#6e6e73]">Nadia Putri</td>
                        <td class="px-6 py-3.5 text-[#1d1d1f]">HayShoes Studio Low (39)</td>
                        <td class="px-6 py-3.5 font-medium">Rp 1.499.000</td>
                        <td class="px-6 py-3.5"><span class="rounded-full bg-[#fff4e5] px-2.5 py-0.5 text-[11px] font-medium text-[#b25000]">Processing</span></td>
                    </tr>
                    <tr>
                        <td class="px-6 py-3.5 font-medium text-[#1d1d1f]">#HS-2039</td>
                        <td class="px-6 py-3.5 text-[#6e6e73]">Dimas Wijaya</td>
                        <td class="px-6 py-3.5 text-[#1d1d1f]">HayShoes Court Max (43)</td>
                        <td class="px-6 py-3.5 font-medium">Rp 2.299.000</td>
                        <td class="px-6 py-3.5"><span class="rounded-full bg-[#e8f8ed] px-2.5 py-0.5 text-[11px] font-medium text-[#1e7e34]">Delivered</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
