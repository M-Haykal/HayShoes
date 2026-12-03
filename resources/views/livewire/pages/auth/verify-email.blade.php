<?php

use App\Livewire\Actions\Logout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    /**
     * Send an email verification notification to the user.
     */
    public function sendVerification(): void
    {
        if (Auth::user()->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('home', absolute: false), navigate: true);

            return;
        }

        Auth::user()->sendEmailVerificationNotification();

        Session::flash('status', 'verification-link-sent');
    }

    /**
     * Log the current user out of the application.
     */
    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirect('/', navigate: true);
    }
}; ?>

<div class="text-center">
    <div class="mx-auto mb-5 flex h-16 w-16 items-center justify-center rounded-full bg-[#f5f5f7] text-[#1d1d1f]">
        <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
        </svg>
    </div>

    <h1 class="text-[28px] sm:text-[32px] font-semibold tracking-tight text-[#1d1d1f] leading-tight">
        Verify Your Email
    </h1>

    <p class="mt-3 text-[15px] leading-relaxed text-[#6e6e73]">
        Terima kasih sudah mendaftar. Klik link verifikasi yang kami kirim ke email berikut untuk mengaktifkan akunmu.
    </p>

    @if (auth()->user()?->email)
        <p class="mt-2 text-[14px] font-medium text-[#1d1d1f]">
            {{ auth()->user()->email }}
        </p>
    @endif

    @if (session('status') == 'verification-link-sent')
        <div class="mt-6 rounded-xl bg-[#e8f8ed] border border-[#248a3d]/20 px-4 py-3 text-[13px] font-medium text-[#1e7e34] flex items-center justify-center gap-2">
            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
            <span>{{ __('A new verification link has been sent to the email address you provided during registration.') }}</span>
        </div>
    @endif

    <div class="mt-8 space-y-4">
        <button
            type="button"
            wire:click="sendVerification"
            wire:loading.attr="disabled"
            class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-[#1d1d1f] px-5 py-3.5 text-[16px] font-medium text-white shadow-sm hover:bg-[#000000] active:scale-[0.99] focus:outline-none focus:ring-4 focus:ring-[#1d1d1f]/25 transition-all duration-150 disabled:opacity-60"
        >
            <span wire:loading.remove wire:target="sendVerification">Kirim Ulang Email Verifikasi</span>
            <span wire:loading wire:target="sendVerification" class="inline-flex items-center gap-2">
                <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Mengirim...
            </span>
        </button>

        <button
            wire:click="logout"
            type="button"
            class="inline-flex items-center justify-center text-[14px] font-medium text-[#1d1d1f] hover:underline focus:outline-none focus:ring-2 focus:ring-[#1d1d1f]/30 rounded px-2 py-1"
        >
            {{ __('Log Out') }}
        </button>
    </div>
</div>
