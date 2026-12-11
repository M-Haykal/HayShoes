<x-guest-layout>
    <div class="text-center mb-8">
        <h1 class="text-[28px] sm:text-[32px] font-semibold tracking-tight">Confirm Password</h1>
        <p class="mt-2 text-[15px] text-[#6e6e73]">Konfirmasi password sebelum melanjutkan.</p>
    </div>
    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4">@csrf
        <x-apple-input id="password" name="password" type="password" label="Password" :has-toggle="true" required
            autocomplete="current-password" />
        <x-input-error :messages="$errors->get('password')" class="text-[13px] text-[#ff3b30]" />
        <button type="submit"
            class="w-full rounded-xl bg-[#1d1d1f] px-5 py-3.5 text-[16px] font-medium text-white hover:bg-black">Confirm</button>
    </form>
</x-guest-layout>
