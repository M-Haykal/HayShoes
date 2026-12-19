@extends('livewire.layouts.admin')

@section('title', 'Staff Profile')
@section('header', 'Account Settings')

@section('content')
    <div class="mx-auto w-full max-w-5xl space-y-7">
        <header class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="text-[10px] font-semibold uppercase tracking-[.18em] text-[#6e6e73]">Staff workspace</p>
                <h1 class="mt-2 text-3xl font-semibold tracking-tight text-[#1d1d1f]">Account settings</h1>
                <p class="mt-2 text-sm text-[#6e6e73]">Kelola identitas dan keamanan akun staff Anda.</p>
            </div>
            <span class="inline-flex w-fit items-center rounded-full bg-white px-3 py-1.5 text-xs text-[#6e6e73]">{{ auth()->user()->roles()->first()?->label ?? 'Staff' }}</span>
        </header>

        @if (session('status'))<div class="rounded-xl bg-white px-4 py-3 text-sm text-[#1d1d1f] shadow-sm">{{ session('status') }}</div>@endif
        @if ($errors->any())<div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</div>@endif

        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')
            <section class="rounded-3xl border border-[#e5e5e7] bg-white p-6 sm:p-8">
                <div class="flex flex-col gap-6 sm:flex-row sm:items-center" x-data="{ preview: null }" x-init="$watch('preview', value => {})">
                    <template x-if="preview">
                        <img :src="preview" class="h-20 w-20 rounded-full object-cover" alt="Preview foto profil">
                    </template>
                    <template x-if="!preview">
                        @if (auth()->user()->photo_path)
                            <img src="{{ asset('storage/' . auth()->user()->photo_path) }}" class="h-20 w-20 rounded-full object-cover" alt="Foto profil saat ini">
                        @else
                            <span class="flex h-20 w-20 items-center justify-center rounded-full bg-[#f5f5f7] text-xl font-semibold text-[#1d1d1f]">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 2)) }}</span>
                        @endif
                    </template>
                    <div><h2 class="text-lg font-semibold">Foto profil</h2><p class="mt-1 text-sm text-[#6e6e73]">Foto ini tampil di sidebar dashboard staff.</p><label for="photo" class="mt-3 inline-flex cursor-pointer rounded-full border border-[#d2d2d7] px-4 py-2 text-xs font-medium hover:bg-[#f5f5f7]">Pilih foto<input id="photo" name="photo" type="file" accept="image/*" class="sr-only" @change="const file = $event.target.files[0]; if (file) { preview = URL.createObjectURL(file) }"></label><p x-show="preview" class="mt-2 text-xs text-[#6e6e73]">Preview foto baru. Simpan perubahan untuk menerapkannya.</p></div>
                </div>
            </section>

            <section class="rounded-3xl border border-[#e5e5e7] bg-white p-6 sm:p-8">
                <div class="mb-6"><h2 class="text-lg font-semibold">Informasi staff</h2><p class="mt-1 text-sm text-[#6e6e73]">Nama dan kontak untuk kebutuhan operasional.</p></div>
                <div class="grid gap-5 sm:grid-cols-2">
                    <label class="text-sm font-medium">Nama lengkap<input name="name" value="{{ old('name', auth()->user()->name) }}" required class="mt-2 block w-full rounded-xl border-[#d2d2d7] text-sm focus:border-[#1d1d1f] focus:ring-[#1d1d1f]"></label>
                    <label class="text-sm font-medium">Username<input name="username" value="{{ old('username', auth()->user()->username) }}" class="mt-2 block w-full rounded-xl border-[#d2d2d7] text-sm focus:border-[#1d1d1f] focus:ring-[#1d1d1f]" placeholder="contoh: hayzee"></label>
                    <label class="text-sm font-medium">Email<input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required class="mt-2 block w-full rounded-xl border-[#d2d2d7] text-sm focus:border-[#1d1d1f] focus:ring-[#1d1d1f]"></label>
                    <label class="text-sm font-medium">Nomor telepon<input name="phone" value="{{ old('phone', auth()->user()->phone) }}" class="mt-2 block w-full rounded-xl border-[#d2d2d7] text-sm focus:border-[#1d1d1f] focus:ring-[#1d1d1f]" placeholder="08xxxxxxxxxx"></label>
                </div>
            </section>

            <section class="rounded-3xl border border-[#e5e5e7] bg-white p-6 sm:p-8">
                <div class="mb-6"><h2 class="text-lg font-semibold">Keamanan akun</h2><p class="mt-1 text-sm text-[#6e6e73]">Isi hanya jika ingin mengganti password.</p></div>
                <div class="grid gap-5 sm:grid-cols-3">
                    <label class="text-sm font-medium">Password saat ini<input type="password" name="current_password" autocomplete="current-password" class="mt-2 block w-full rounded-xl border-[#d2d2d7] text-sm focus:border-[#1d1d1f] focus:ring-[#1d1d1f]"></label>
                    <label class="text-sm font-medium">Password baru<input type="password" name="password" autocomplete="new-password" class="mt-2 block w-full rounded-xl border-[#d2d2d7] text-sm focus:border-[#1d1d1f] focus:ring-[#1d1d1f]"></label>
                    <label class="text-sm font-medium">Konfirmasi password<input type="password" name="password_confirmation" autocomplete="new-password" class="mt-2 block w-full rounded-xl border-[#d2d2d7] text-sm focus:border-[#1d1d1f] focus:ring-[#1d1d1f]"></label>
                </div>
            </section>

            <div class="flex justify-end"><button type="submit" class="rounded-full bg-[#1d1d1f] px-6 py-3 text-sm font-medium text-white transition hover:bg-black">Simpan perubahan</button></div>
        </form>
    </div>
@endsection
