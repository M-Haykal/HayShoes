<?php

namespace App\Livewire\Admin\Promotions;

use App\Models\PromoBanner;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class Index extends Component
{
    use WithFileUploads;

    public string $bannerTitle = '';
    public string $bannerSubtitle = '';
    public string $bannerCtaLabel = '';
    public string $bannerCtaUrl = '';
    public $bannerImage;

    public function createBanner(): void
    {
        abort_unless(auth()->user()->hasPermission('manage_promo_banners'), 403);
        $data = $this->validate([
            'bannerTitle' => ['required', 'string', 'max:120'],
            'bannerSubtitle' => ['nullable', 'string', 'max:255'],
            'bannerCtaLabel' => ['nullable', 'string', 'max:40'],
            'bannerCtaUrl' => ['nullable', 'url', 'max:2048'],
            'bannerImage' => ['required', 'image', 'max:5120'],
        ]);

        $path = $this->bannerImage->store('promo-banners', 'public');
        PromoBanner::create([
            'created_by' => auth()->id(), 'title' => $data['bannerTitle'],
            'subtitle' => $data['bannerSubtitle'] ?: null, 'cta_label' => $data['bannerCtaLabel'] ?: null,
            'cta_url' => $data['bannerCtaUrl'] ?: null, 'image_path' => $path, 'is_active' => true,
        ]);
        $this->reset(['bannerTitle', 'bannerSubtitle', 'bannerCtaLabel', 'bannerCtaUrl', 'bannerImage']);
        session()->flash('banner-saved', 'Banner promo berhasil ditambahkan.');
    }

    public function toggleBanner(int $bannerId): void
    {
        abort_unless(auth()->user()->hasPermission('manage_promo_banners'), 403);
        $banner = PromoBanner::findOrFail($bannerId);
        $banner->update(['is_active' => ! $banner->is_active]);
    }

    public function deleteBanner(int $bannerId): void
    {
        abort_unless(auth()->user()->hasPermission('manage_promo_banners'), 403);
        $banner = PromoBanner::findOrFail($bannerId);
        Storage::disk('public')->delete($banner->image_path);
        $banner->delete();
    }

    public function render()
    {
        abort_unless(auth()->user()->hasPermission('manage_promo_banners'), 403);
        return view('livewire.admin.promotions.index', ['banners' => PromoBanner::latest()->get()]);
    }
}
