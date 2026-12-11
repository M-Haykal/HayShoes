<x-guest-layout>
    <div class="text-center mb-8">
        <h1 class="text-[28px] sm:text-[32px] font-semibold tracking-tight">Forgot Password?</h1>
        <p class="mt-2 text-[15px] text-[#6e6e73]">Masukkan email untuk menerima link reset password.</p>
    </div>
    @if (session('status'))
        <div class="mb-5 rounded-xl bg-[#e8f8ed] px-4 py-3 text-[13px] text-[#1e7e34]">{{ session('status') }}</div>
    @endif
    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">@csrf
        <x-apple-input id="email" name="email" type="email" label="Email" :value="old('email')" :has-error="$errors->has('email')"
            required autofocus autocomplete="username" />
        <x-input-error :messages="$errors->get('email')" class="text-[13px] text-[#ff3b30]" />
        <button type="submit"
            class="w-full rounded-xl bg-[#1d1d1f] px-5 py-3.5 text-[16px] font-medium text-white hover:bg-black">Kirim
            Link Reset Password</button>
    </form>
    <div class="mt-8 pt-6 border-t border-[#d2d2d7]/60 text-center"><a href="{{ route('login') }}"
            class="text-[14px] font-medium hover:underline">&larr; Kembali ke Sign In</a></div>
</x-guest-layout>
