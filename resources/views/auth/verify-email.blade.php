<x-guest-layout>
    <div class="text-center">
        <div class="mx-auto mb-5 flex h-16 w-16 items-center justify-center rounded-full bg-[#f5f5f7] text-[#1d1d1f]">✉
        </div>
        <h1 class="text-[28px] sm:text-[32px] font-semibold tracking-tight">Verify Your Email</h1>
        <p class="mt-3 text-[15px] leading-relaxed text-[#6e6e73]">Klik link verifikasi yang kami kirim ke email berikut
            untuk mengaktifkan akunmu.</p>
        <p class="mt-2 text-[14px] font-medium">{{ auth()->user()->email }}</p>
        @if (session('status') === 'verification-link-sent')
            <div class="mt-6 rounded-xl bg-[#e8f8ed] px-4 py-3 text-[13px] text-[#1e7e34]">Email verifikasi baru sudah
                dikirim.</div>
        @endif
        <form method="POST" action="{{ route('verification.send') }}" class="mt-8">@csrf<button type="submit"
                class="w-full rounded-xl bg-[#1d1d1f] px-5 py-3.5 text-[16px] font-medium text-white hover:bg-black">Kirim
                Ulang Email Verifikasi</button></form>
        <form method="POST" action="{{ route('logout') }}" class="mt-4">@csrf<button type="submit"
                class="text-[14px] font-medium hover:underline">Log Out</button></form>
    </div>
</x-guest-layout>
