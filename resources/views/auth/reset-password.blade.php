<x-guest-layout>
    <div class="text-center mb-8">
        <h1 class="text-[28px] sm:text-[32px] font-semibold tracking-tight">Create New Password</h1>
        <p class="mt-2 text-[15px] text-[#6e6e73]">Buat password baru untuk akun HayShoes kamu.</p>
    </div>
    <form method="POST" action="{{ route('password.store') }}" class="space-y-4">@csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <x-apple-input id="email" name="email" type="email" label="Email" :value="old('email', $email)" required autofocus
            autocomplete="username" />
        <x-apple-input id="password" name="password" type="password" label="Password Baru" :has-toggle="true" required
            autocomplete="new-password" :has-error="$errors->has('password')" />
        <x-input-error :messages="$errors->get('password')" class="text-[13px] text-[#ff3b30]" />
        <x-apple-input id="password_confirmation" name="password_confirmation" type="password"
            label="Konfirmasi Password" :has-toggle="true" required autocomplete="new-password" />
        <button type="submit"
            class="w-full rounded-xl bg-[#1d1d1f] px-5 py-3.5 text-[16px] font-medium text-white hover:bg-black">Simpan
            Password Baru</button>
    </form>
</x-guest-layout>
