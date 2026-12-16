<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class WilayahController extends Controller
{
    private const BASE_URL = 'https://wilayah.id/api';

    /**
     * Get all provinces (cached for 30 days).
     */
    public function provinces(): JsonResponse
    {
        $data = $this->fetchCached('wilayah.provinces', self::BASE_URL.'/provinces.json');

        return $this->jsonResponse($data);
    }

    /**
     * Get regencies/cities for a given province code (cached for 30 days).
     */
    public function regencies(string $provinceCode): JsonResponse
    {
        abort_unless(preg_match('/^\d{2}$/', $provinceCode) === 1, 404);

        $data = $this->fetchCached(
            "wilayah.regencies.{$provinceCode}",
            self::BASE_URL."/regencies/{$provinceCode}.json"
        );

        return $this->jsonResponse($data);
    }

    /**
     * Get districts (kecamatan) for a given regency code (cached for 30 days).
     */
    public function districts(string $regencyCode): JsonResponse
    {
        abort_unless(preg_match('/^\d{2}\.\d{2}$/', $regencyCode) === 1, 404);

        $data = $this->fetchCached(
            "wilayah.districts.{$regencyCode}",
            self::BASE_URL."/districts/{$regencyCode}.json"
        );

        return $this->jsonResponse($data);
    }

    /**
     * Get villages (kelurahan/desa) for a given district code (cached for 30 days).
     */
    public function villages(string $districtCode): JsonResponse
    {
        abort_unless(preg_match('/^\d{2}\.\d{2}\.\d{2}$/', $districtCode) === 1, 404);

        $data = $this->fetchCached(
            "wilayah.villages.{$districtCode}",
            self::BASE_URL."/villages/{$districtCode}.json"
        );

        return $this->jsonResponse($data);
    }

    /**
     * Fetch from wilayah.id and store in Laravel cache only when valid.
     *
     * @return array<int, array<string, mixed>>
     */
    private function fetchCached(string $cacheKey, string $url): array
    {
        $cached = Cache::get($cacheKey);
        if (is_array($cached) && $cached !== []) {
            return $cached;
        }

        $response = Http::timeout(10)->acceptJson()->get($url);

        if (! $response->successful()) {
            return [];
        }

        $items = $response->json('data');
        if (! is_array($items) || $items === []) {
            return [];
        }

        Cache::put($cacheKey, $items, now()->addDays(30));

        return $items;
    }

    /**
     * Return JSON with browser caching headers.
     *
     * @param array<int, array<string, mixed>> $data
     */
    private function jsonResponse(array $data): JsonResponse
    {
        return response()
            ->json(['data' => $data])
            ->header('Cache-Control', 'public, max-age=86400');
    }
}
