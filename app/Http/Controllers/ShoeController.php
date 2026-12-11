<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ShoeController extends Controller
{
    /**
     * Get the central shoe catalog.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function catalog(): array
    {
        return [
            [
                'slug' => 'hayshoes-air-pro',
                'name' => 'HayShoes Air Pro',
                'category' => 'Running',
                'badge' => 'New',
                'tagline' => 'Ultra-responsive foam for daily miles.',
                'description' => 'Engineered with dual-density cushioning and a breathable knit upper. Customize every panel to match your personal stride.',
                'price' => 'Rp 1.899.000',
                'colors' => ['#1d1d1f', '#6e6e73', '#e5e5ea'],
                'defaults' => [
                    'body' => '#1d1d1f',
                    'tongue' => '#2c2c2e',
                    'sole' => '#f5f5f7',
                    'laces' => '#ffffff',
                ],
            ],
            [
                'slug' => 'hayshoes-studio-low',
                'name' => 'HayShoes Studio Low',
                'category' => 'Lifestyle',
                'badge' => 'Bestseller',
                'tagline' => 'Minimalist full-grain leather for everyday wear.',
                'description' => 'Clean architectural lines crafted from supple full-grain leather. Designed to pair effortlessly with anything in your wardrobe.',
                'price' => 'Rp 1.499.000',
                'colors' => ['#f5f5f7', '#1d1d1f', '#8e8e93'],
                'defaults' => [
                    'body' => '#f5f5f7',
                    'tongue' => '#ffffff',
                    'sole' => '#e5e5ea',
                    'laces' => '#1d1d1f',
                ],
            ],
            [
                'slug' => 'hayshoes-court-max',
                'name' => 'HayShoes Court Max',
                'category' => 'Basketball',
                'badge' => 'Pro',
                'tagline' => 'Locked-in ankle support with explosive grip.',
                'description' => 'Built for hard cuts and high-impact landings with a sculpted heel counter and multidirectional outsole traction.',
                'price' => 'Rp 2.299.000',
                'colors' => ['#1d1d1f', '#48484a', '#ffffff'],
                'defaults' => [
                    'body' => '#1d1d1f',
                    'tongue' => '#1d1d1f',
                    'sole' => '#d2d2d7',
                    'laces' => '#ffffff',
                ],
            ],
            [
                'slug' => 'hayshoes-glide-knit',
                'name' => 'HayShoes Glide Knit',
                'category' => 'Running',
                'badge' => null,
                'tagline' => 'Breathable engineered mesh that moves with you.',
                'description' => 'Lightweight seamless knit wraps your foot in adaptive support for effortless tempo runs and all-day comfort.',
                'price' => 'Rp 1.399.000',
                'colors' => ['#6e6e73', '#1d1d1f', '#d2d2d7'],
                'defaults' => [
                    'body' => '#6e6e73',
                    'tongue' => '#48484a',
                    'sole' => '#ffffff',
                    'laces' => '#1d1d1f',
                ],
            ],
            [
                'slug' => 'hayshoes-classic-01',
                'name' => 'HayShoes Classic 01',
                'category' => 'Lifestyle',
                'badge' => null,
                'tagline' => 'Timeless court silhouette, refined comfort.',
                'description' => 'Our original monochrome silhouette updated with memory-foam insoles and reinforced stitching.',
                'price' => 'Rp 1.199.000',
                'colors' => ['#ffffff', '#1d1d1f', '#8e8e93'],
                'defaults' => [
                    'body' => '#ffffff',
                    'tongue' => '#f5f5f7',
                    'sole' => '#1d1d1f',
                    'laces' => '#1d1d1f',
                ],
            ],
            [
                'slug' => 'hayshoes-apex-carbon',
                'name' => 'HayShoes Apex Carbon',
                'category' => 'Running',
                'badge' => 'Limited',
                'tagline' => 'Full-length carbon plate built for race day.',
                'description' => 'Maximum energy return meets featherweight construction. Built for athletes chasing personal bests.',
                'price' => 'Rp 2.799.000',
                'colors' => ['#1d1d1f', '#8e8e93', '#ffffff'],
                'defaults' => [
                    'body' => '#2c2c2e',
                    'tongue' => '#1d1d1f',
                    'sole' => '#ffffff',
                    'laces' => '#d2d2d7',
                ],
            ],
        ];
    }

    /**
     * Display the storefront landing page.
     */
    public function landing(): View
    {
        return view('landing-page', [
            'shoes' => self::catalog(),
        ]);
    }

    /**
     * Display the product detail page with 3D shoe customizer.
     */
    public function show(string $slug): View
    {
        $catalog = collect(self::catalog());
        $shoe = $catalog->firstWhere('slug', $slug);

        abort_if(! $shoe, 404);

        $relatedShoes = $catalog->where('slug', '!=', $slug)->take(3)->values()->all();

        return view('livewire.user.shoes.show', [
            'shoe' => $shoe,
            'relatedShoes' => $relatedShoes,
        ]);
    }
}
