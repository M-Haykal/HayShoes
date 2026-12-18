<?php

namespace App\Livewire\Admin\Dashboard;

use App\Models\PromoBanner;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        $user = auth()->user();
        $role = $user->roles()->orderByRaw("CASE name WHEN 'admin' THEN 0 ELSE 1 END")->first()?->name ?? 'customer_service';
        $roleLabels = [
            'admin' => 'Administrator',
            'warehouse' => 'Warehouse',
            'production' => 'Production',
            'customer_service' => 'Customer Service',
            'marketing' => 'Marketing',
        ];

        $metrics = match ($role) {
            'warehouse' => [
                ['label' => 'Pesanan perlu diproses', 'value' => DB::table('orders')->whereIn('status', ['processing', 'pending'])->count(), 'note' => 'Antrean untuk pengemasan'],
                ['label' => 'SKU aktif', 'value' => DB::table('shoes')->where('is_active', true)->count(), 'note' => 'Katalog yang tersedia'],
                ['label' => 'Stok menipis', 'value' => DB::table('shoe_sizes')->whereRaw('(stock - reserved_stock) <= 5')->count(), 'note' => 'Ukuran dengan stok ≤ 5'],
            ],
            'production' => [
                ['label' => 'Dalam produksi', 'value' => DB::table('orders')->where('status', 'processing')->count(), 'note' => 'Pesanan yang sedang dikerjakan'],
                ['label' => 'Produk aktif', 'value' => DB::table('shoes')->where('is_active', true)->count(), 'note' => 'Model sepatu di katalog'],
                ['label' => 'Varian ukuran', 'value' => DB::table('shoe_sizes')->where('is_active', true)->count(), 'note' => 'Ukuran yang dapat diproduksi'],
            ],
            'customer_service' => [
                ['label' => 'Menunggu tindak lanjut', 'value' => DB::table('orders')->whereIn('status', ['pending', 'processing'])->count(), 'note' => 'Pesanan yang perlu dipantau'],
                ['label' => 'Pesanan selesai', 'value' => DB::table('orders')->where('status', 'completed')->count(), 'note' => 'Sepanjang waktu'],
                ['label' => 'Perlu perhatian', 'value' => DB::table('orders')->whereIn('payment_status', ['failed', 'refunded'])->count(), 'note' => 'Status pembayaran bermasalah'],
            ],
            'marketing' => [
                ['label' => 'Semua banner', 'value' => PromoBanner::count(), 'note' => 'Konten promosi tersimpan'],
                ['label' => 'Banner aktif', 'value' => PromoBanner::where('is_active', true)->count(), 'note' => 'Ditampilkan sebagai promosi'],
                ['label' => 'Produk unggulan', 'value' => DB::table('shoes')->where('is_featured', true)->count(), 'note' => 'Produk bertanda featured'],
            ],
            default => [
                ['label' => 'Total pesanan', 'value' => DB::table('orders')->count(), 'note' => 'Seluruh pesanan pelanggan'],
                ['label' => 'Produk aktif', 'value' => DB::table('shoes')->where('is_active', true)->count(), 'note' => 'Model sepatu tersedia'],
                ['label' => 'Banner promo', 'value' => PromoBanner::where('is_active', true)->count(), 'note' => 'Promosi yang aktif'],
            ],
        };

        return view('livewire.admin.dashboard.index', [
            'role' => $role,
            'roleLabel' => $roleLabels[$role] ?? 'Staff',
            'metrics' => $metrics,
            'recentOrders' => in_array($role, ['admin', 'customer_service', 'warehouse'], true)
                ? DB::table('orders')->orderByDesc('created_at')->limit(6)->get()
                : collect(),
        ]);
    }
}
