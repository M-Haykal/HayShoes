@extends('livewire.layouts.user')

@section('title', 'My Profile')

@section('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
    <style>
        #address-map {
            position: relative;
            z-index: 0;
            isolation: isolate;
        }

        #address-map .leaflet-pane {
            z-index: 1;
        }

        #address-map .leaflet-top,
        #address-map .leaflet-bottom {
            z-index: 2;
        }
    </style>
@endsection

@section('content')
    <div class="mx-auto max-w-[1024px] px-5 py-10 sm:py-14">
        <div class="mb-8">
            <p class="text-xs font-semibold uppercase tracking-[.18em] text-gray-500">Account settings</p>
            <h1 class="mt-2 text-3xl font-semibold">My Profile</h1>
            <p class="mt-2 text-sm text-gray-500">Perbarui informasi akun dan alamat pengiriman.</p>
        </div>
        @if (session('status'))
            <div class="mb-6 rounded-xl bg-green-50 p-4 text-sm text-green-700">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="mb-6 rounded-xl bg-red-50 p-4 text-sm text-red-700">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-6">@csrf
            @method('PUT')
            <section class="rounded-3xl border border-gray-200 bg-white p-6 sm:p-8">
                <h2 class="text-lg font-semibold">Personal information</h2>
                <p class="mt-1 text-sm text-gray-500">Nama, username, dan kontak akun.</p>
                <div class="mt-6 flex items-center gap-4">
                    @if (auth()->user()->photo_path)
                        <img src="{{ asset('storage/' . auth()->user()->photo_path) }}"
                            class="h-16 w-16 rounded-full object-cover" alt="Profile photo">
                    @else
                        @php($avatarColors = ['#2563eb', '#7c3aed', '#db2777', '#ea580c', '#059669', '#0891b2', '#c026d3', '#4f46e5'])
                        @php($avatarColor = $avatarColors[crc32((string) auth()->id()) % count($avatarColors)])
                        <span
                            class="flex h-16 w-16 items-center justify-center rounded-full text-xl font-semibold text-white"
                            style="background-color: {{ $avatarColor }}">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 2)) }}</span>
                    @endif
                    <div><label class="block text-sm font-medium" for="photo">Profile photo</label><input id="photo"
                            name="photo" type="file" accept="image/*" class="mt-2 block w-full text-sm text-gray-500">
                    </div>
                </div>
                <div class="mt-6 grid gap-5 sm:grid-cols-2"><label class="text-sm font-medium">Full name<input
                            name="name" value="{{ old('name', auth()->user()->name) }}" required
                            class="mt-2 block w-full rounded-xl border-gray-300 text-sm focus:border-gray-800 focus:ring-gray-800"></label><label
                        class="text-sm font-medium">Username<input name="username"
                            value="{{ old('username', auth()->user()->username) }}"
                            class="mt-2 block w-full rounded-xl border-gray-300 text-sm focus:border-gray-800 focus:ring-gray-800"
                            placeholder="contoh: hayzee"></label><label class="text-sm font-medium">Email<input
                            type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required
                            class="mt-2 block w-full rounded-xl border-gray-300 text-sm focus:border-gray-800 focus:ring-gray-800"></label><label
                        class="text-sm font-medium">Phone number<input name="phone"
                            value="{{ old('phone', auth()->user()->phone) }}"
                            class="mt-2 block w-full rounded-xl border-gray-300 text-sm focus:border-gray-800 focus:ring-gray-800"
                            placeholder="08xxxxxxxxxx"></label></div>
            </section>
            <section class="rounded-3xl border border-gray-200 bg-white p-6 sm:p-8"
                x-data="wilayahSelector({
                    province: @js(old('province', auth()->user()->province ?? '')),
                    city: @js(old('city', auth()->user()->city ?? '')),
                    district: @js(old('district', auth()->user()->district ?? '')),
                    village: @js(old('village', auth()->user()->village ?? ''))
                })">
                <h2 class="text-lg font-semibold">Shipping address</h2>
                <p class="mt-1 text-sm text-gray-500">Pilih provinsi, kota/kabupaten, kecamatan, dan kelurahan secara berurutan atau pilih titik di peta.</p>
                <div class="mt-6 grid gap-5 sm:grid-cols-2">
                    <label class="text-sm font-medium sm:col-span-2">Street address
                        <textarea name="address" rows="3"
                            class="mt-2 block w-full rounded-xl border-gray-300 text-sm focus:border-gray-800 focus:ring-gray-800">{{ old('address', auth()->user()->address) }}</textarea>
                    </label>

                    <!-- Province -->
                    <label class="text-sm font-medium">
                        <span class="flex items-center justify-between">
                            <span>Province</span>
                            <span x-show="loading.provinces" class="text-xs font-normal text-gray-400">Memuat...</span>
                        </span>
                        <select
                            name="province"
                            x-model="selectedProvince"
                            @change="onProvinceChange()"
                            class="mt-2 block w-full rounded-xl border-gray-300 text-sm focus:border-gray-800 focus:ring-gray-800"
                        >
                            <option value="">-- Pilih Provinsi --</option>
                            <template x-for="item in provinces" :key="item.code">
                                <option :value="item.name" :selected="item.name === selectedProvince" x-text="item.name"></option>
                            </template>
                        </select>
                    </label>

                    <!-- City / Regency -->
                    <label class="text-sm font-medium">
                        <span class="flex items-center justify-between">
                            <span>City / Regency</span>
                            <span x-show="loading.regencies" class="text-xs font-normal text-gray-400">Memuat...</span>
                        </span>
                        <select
                            name="city"
                            x-model="selectedCity"
                            @change="onCityChange()"
                            :disabled="!selectedProvince || loading.regencies"
                            class="mt-2 block w-full rounded-xl border-gray-300 text-sm focus:border-gray-800 focus:ring-gray-800 disabled:bg-gray-100 disabled:text-gray-400"
                        >
                            <option value="">-- Pilih Kota / Kabupaten --</option>
                            <template x-for="item in regencies" :key="item.code">
                                <option :value="item.name" :selected="item.name === selectedCity" x-text="item.name"></option>
                            </template>
                        </select>
                    </label>

                    <!-- District (Kecamatan) -->
                    <label class="text-sm font-medium">
                        <span class="flex items-center justify-between">
                            <span>District (Kecamatan)</span>
                            <span x-show="loading.districts" class="text-xs font-normal text-gray-400">Memuat...</span>
                        </span>
                        <select
                            name="district"
                            x-model="selectedDistrict"
                            @change="onDistrictChange()"
                            :disabled="!selectedCity || loading.districts"
                            class="mt-2 block w-full rounded-xl border-gray-300 text-sm focus:border-gray-800 focus:ring-gray-800 disabled:bg-gray-100 disabled:text-gray-400"
                        >
                            <option value="">-- Pilih Kecamatan --</option>
                            <template x-for="item in districts" :key="item.code">
                                <option :value="item.name" :selected="item.name === selectedDistrict" x-text="item.name"></option>
                            </template>
                        </select>
                    </label>

                    <!-- Village (Kelurahan / Desa) -->
                    <label class="text-sm font-medium">
                        <span class="flex items-center justify-between">
                            <span>Village (Kelurahan / Desa)</span>
                            <span x-show="loading.villages" class="text-xs font-normal text-gray-400">Memuat...</span>
                        </span>
                        <select
                            name="village"
                            x-model="selectedVillage"
                            :disabled="!selectedDistrict || loading.villages"
                            class="mt-2 block w-full rounded-xl border-gray-300 text-sm focus:border-gray-800 focus:ring-gray-800 disabled:bg-gray-100 disabled:text-gray-400"
                        >
                            <option value="">-- Pilih Kelurahan / Desa --</option>
                            <template x-for="item in villages" :key="item.code">
                                <option :value="item.name" :selected="item.name === selectedVillage" x-text="item.name"></option>
                            </template>
                        </select>
                    </label>

                    <label class="text-sm font-medium">Postal code<input name="postal_code"
                            value="{{ old('postal_code', auth()->user()->postal_code) }}"
                            class="mt-2 block w-full rounded-xl border-gray-300 text-sm focus:border-gray-800 focus:ring-gray-800"></label>
                    <input type="hidden" id="latitude" name="latitude" value="{{ old('latitude', auth()->user()->latitude) }}">
                    <input type="hidden" id="longitude" name="longitude" value="{{ old('longitude', auth()->user()->longitude) }}">
                </div>
                <div class="mt-5 flex flex-wrap items-center gap-3"><button type="button" id="locate-me"
                        class="rounded-full border border-gray-300 px-4 py-2 text-sm font-medium hover:bg-gray-50">Gunakan
                        lokasi saya</button><span id="location-status" class="text-sm text-gray-500" role="status"
                        aria-live="polite"></span></div>
                <div class="mt-4">
                    <div id="address-map" class="h-80 overflow-hidden rounded-2xl border border-gray-200"
                        data-lat="{{ old('latitude', auth()->user()->latitude ?? -6.2) }}"
                        data-lng="{{ old('longitude', auth()->user()->longitude ?? 106.816666) }}"></div>
                    <p class="mt-2 text-xs text-gray-500">Klik peta atau geser pin untuk memilih lokasi pengiriman.</p>
                </div>
            </section>
            <section class="rounded-3xl border border-gray-200 bg-white p-6 sm:p-8">
                <h2 class="text-lg font-semibold">Change password</h2>
                <p class="mt-1 text-sm text-gray-500">Kosongkan bila tidak ingin mengganti password.</p>
                <div class="mt-6 grid gap-5 sm:grid-cols-3"><label class="text-sm font-medium">Current password<input
                            type="password" name="current_password" autocomplete="current-password"
                            class="mt-2 block w-full rounded-xl border-gray-300 text-sm"></label><label
                        class="text-sm font-medium">New password<input type="password" name="password"
                            autocomplete="new-password"
                            class="mt-2 block w-full rounded-xl border-gray-300 text-sm"></label><label
                        class="text-sm font-medium">Confirm password<input type="password" name="password_confirmation"
                            autocomplete="new-password"
                            class="mt-2 block w-full rounded-xl border-gray-300 text-sm"></label></div>
            </section>
            <div class="flex justify-end"><button
                    class="rounded-full bg-[#1d1d1f] px-6 py-3 text-sm font-medium text-white hover:bg-black">Save
                    changes</button></div>
        </form>
    </div>
@endsection

@section('scripts')
    <script>
        window.wilayahSelector = function(initial) {
            const memCache = {};
            const STORAGE_PREFIX = 'hayshoes_wilayah_v1_';

            async function fetchWithCache(key, url) {
                if (memCache[key]) return memCache[key];

                try {
                    const saved = localStorage.getItem(STORAGE_PREFIX + key);
                    if (saved) {
                        const parsed = JSON.parse(saved);
                        if (Array.isArray(parsed) && parsed.length > 0) {
                            memCache[key] = parsed;
                            return parsed;
                        }
                    }
                } catch (_) {}

                const response = await fetch(url, { headers: { 'Accept': 'application/json' } });
                if (!response.ok) return [];
                const payload = await response.json();
                const items = Array.isArray(payload.data) ? payload.data : [];

                if (items.length > 0) {
                    memCache[key] = items;
                    try {
                        localStorage.setItem(STORAGE_PREFIX + key, JSON.stringify(items));
                    } catch (_) {}
                }

                return items;
            }

            return {
                provinces: [],
                regencies: [],
                districts: [],
                villages: [],
                selectedProvince: initial.province || '',
                selectedCity: initial.city || '',
                selectedDistrict: initial.district || '',
                selectedVillage: initial.village || '',
                loading: {
                    provinces: false,
                    regencies: false,
                    districts: false,
                    villages: false,
                },

                async init() {
                    this.loading.provinces = true;
                    this.provinces = await fetchWithCache('provinces', '/api/wilayah/provinces');
                    this.loading.provinces = false;

                    if (this.selectedProvince) {
                        await this.loadRegencies(false);
                    }
                    if (this.selectedCity) {
                        await this.loadDistricts(false);
                    }
                    if (this.selectedDistrict) {
                        await this.loadVillages(false);
                    }
                },

                async onProvinceChange() {
                    this.selectedCity = '';
                    this.selectedDistrict = '';
                    this.selectedVillage = '';
                    this.regencies = [];
                    this.districts = [];
                    this.villages = [];
                    if (this.selectedProvince) {
                        await this.loadRegencies(true);
                    }
                },

                async onCityChange() {
                    this.selectedDistrict = '';
                    this.selectedVillage = '';
                    this.districts = [];
                    this.villages = [];
                    if (this.selectedCity) {
                        await this.loadDistricts(true);
                    }
                },

                async onDistrictChange() {
                    this.selectedVillage = '';
                    this.villages = [];
                    if (this.selectedDistrict) {
                        await this.loadVillages(true);
                    }
                },

                async loadRegencies(resetOnMiss) {
                    const prov = this.provinces.find(p => p.name.toLowerCase() === this.selectedProvince.toLowerCase());
                    if (!prov) {
                        if (resetOnMiss) this.selectedCity = '';
                        return;
                    }
                    this.selectedProvince = prov.name;
                    this.loading.regencies = true;
                    this.regencies = await fetchWithCache(`regencies_${prov.code}`, `/api/wilayah/regencies/${prov.code}`);
                    this.loading.regencies = false;
                },

                async loadDistricts(resetOnMiss) {
                    const reg = this.regencies.find(r => r.name.toLowerCase() === this.selectedCity.toLowerCase());
                    if (!reg) {
                        if (resetOnMiss) this.selectedDistrict = '';
                        return;
                    }
                    this.selectedCity = reg.name;
                    this.loading.districts = true;
                    this.districts = await fetchWithCache(`districts_${reg.code}`, `/api/wilayah/districts/${reg.code}`);
                    this.loading.districts = false;
                },

                async loadVillages(resetOnMiss) {
                    const dist = this.districts.find(d => d.name.toLowerCase() === this.selectedDistrict.toLowerCase());
                    if (!dist) {
                        if (resetOnMiss) this.selectedVillage = '';
                        return;
                    }
                    this.selectedDistrict = dist.name;
                    this.loading.villages = true;
                    this.villages = await fetchWithCache(`villages_${dist.code}`, `/api/wilayah/villages/${dist.code}`);
                    this.loading.villages = false;
                }
            };
        };
    </script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const el = document.getElementById('address-map');
            if (!el || !window.L || el.dataset.ready) return;
            el.dataset.ready = '1';
            const lat = Number(el.dataset.lat),
                lng = Number(el.dataset.lng);
            const map = L.map(el, {
                zoomControl: true,
                zoomSnap: 1
            }).setView([lat, lng], 13);
            L.tileLayer(
                'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                    maxZoom: 19,
                    attribution: 'Tiles &copy; Esri'
                }).addTo(map);
            L.tileLayer(
                'https://services.arcgisonline.com/ArcGIS/rest/services/Reference/World_Boundaries_and_Places/MapServer/tile/{z}/{y}/{x}', {
                    maxZoom: 19,
                    attribution: 'Labels &copy; Esri',
                    pane: 'overlayPane'
                }).addTo(map);
            const marker = L.marker([lat, lng], {
                draggable: true
            }).addTo(map);
            const status = document.getElementById('location-status');
            const addressField = document.querySelector('[name="address"]');
            const cityField = document.querySelector('[name="city"]');
            const provinceField = document.querySelector('[name="province"]');
            const postalCodeField = document.querySelector('[name="postal_code"]');
            let lookupTimer;
            const setPoint = (point) => {
                document.getElementById('latitude').value = point.lat.toFixed(7);
                document.getElementById('longitude').value = point.lng.toFixed(7);
            };
            const lookupAddress = async (point) => {
                status.textContent = 'Mencari alamat…';
                clearTimeout(lookupTimer);
                lookupTimer = setTimeout(async () => {
                    try {
                        const params = new URLSearchParams({
                            format: 'jsonv2',
                            lat: point.lat,
                            lon: point.lng,
                            addressdetails: 1
                        });
                        const response = await fetch(
                            `https://nominatim.openstreetmap.org/reverse?${params}`, {
                                headers: {
                                    'Accept': 'application/json'
                                }
                            });
                        if (!response.ok) throw new Error('Address lookup failed');
                        const result = await response.json();
                        const parts = result.address || {};
                        const street = [parts.road, parts.house_number].filter(Boolean).join(
                            ' ');
                        if (result.display_name && addressField) addressField.value = street ||
                            result.display_name.split(',').slice(0, 2).join(',').trim();
                        if (cityField) cityField.value = parts.city || parts.town || parts
                            .village || parts.municipality || cityField.value;
                        if (provinceField) provinceField.value = parts.state || parts.region ||
                            provinceField.value;
                        if (postalCodeField) postalCodeField.value = parts.postcode ||
                            postalCodeField.value;
                        status.textContent =
                            'Alamat ditemukan. Silakan periksa sebelum menyimpan.';
                    } catch (error) {
                        status.textContent =
                            'Alamat otomatis tidak tersedia. Silakan isi alamat secara manual.';
                    }
                }, 700);
            };
            setPoint({
                lat,
                lng
            });
            map.on('click', event => {
                marker.setLatLng(event.latlng);
                setPoint(event.latlng);
                lookupAddress(event.latlng);
            });
            marker.on('dragend', event => {
                const point = event.target.getLatLng();
                setPoint(point);
                lookupAddress(point);
            });
            document.getElementById('locate-me')?.addEventListener('click', () => {
                if (!navigator.geolocation) {
                    status.textContent = 'Browser ini tidak mendukung lokasi perangkat.';
                    return;
                }
                status.textContent = 'Meminta izin lokasi…';
                navigator.geolocation.getCurrentPosition(position => {
                    const point = {
                        lat: position.coords.latitude,
                        lng: position.coords.longitude
                    };
                    map.setView([point.lat, point.lng], 16);
                    marker.setLatLng(point);
                    setPoint(point);
                    lookupAddress(point);
                }, error => {
                    status.textContent = error.code === error.PERMISSION_DENIED ?
                        'Izin lokasi ditolak. Pilih titik secara manual di peta.' :
                        'Lokasi tidak berhasil didapatkan. Coba lagi atau pilih titik di peta.';
                }, {
                    enableHighAccuracy: true,
                    timeout: 10000,
                    maximumAge: 0
                });
            });
            setTimeout(() => map.invalidateSize(), 100);
        });
    </script>
@endsection
