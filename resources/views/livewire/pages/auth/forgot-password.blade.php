<?php

use Illuminate\Support\Facades\Password;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public string $email = '';

    /**
     * Send a password reset link to the provided email address.
     */
    public function sendPasswordResetLink(): void
    {
        $this->validate([
            'email' => ['required', 'string', 'email'],
        ]);

        // We will send the password reset link to this user. Once we have attempted
        // to send the link, we will examine the response then see the message we
        // need to show to the user. Finally, we'll send out a proper response.
        $status = Password::sendResetLink(
            $this->only('email')
        );

        if ($status != Password::RESET_LINK_SENT) {
            $this->addError('email', __($status));

            return;
        }

        $this->reset('email');

        session()->flash('status', __($status));
    }
}; ?>

<div>
    <div class="mb-8 text-center">
        <h1 class="text-[28px] sm:text-[32px] font-semibold tracking-tight text-[#1d1d1f] leading-tight">
            Forgot Password?
        </h1>
        <p class="mt-2 text-[15px] leading-relaxed text-[#6e6e73]">
            Masukkan email akunmu dan kami akan mengirimkan link untuk membuat password baru.
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form wire:submit="sendPasswordResetLink" class="space-y-4">
        <!-- Email Address -->
        <div>
            <x-apple-input wire:model="email" id="email" name="email" type="email" label="Email" required autofocus autocomplete="username" :has-error="$errors->has('email')" />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-[13px] text-[#ff3b30]" />
        </div>

        <div class="pt-2">
            <button type="submit" class="w-full inline-flex items-center justify-center rounded-xl bg-[#1d1d1f] px-5 py-3.5 text-[16px] font-medium text-white shadow-sm hover:bg-black focus:outline-none focus:ring-4 focus:ring-[#1d1d1f]/25 transition-all">
                Kirim Link Reset Password
            </button>
        </div>
    </form>

    <div class="mt-8 pt-6 border-t border-[#d2d2d7]/60 text-center">
        <a href="{{ route('login') }}" wire:navigate class="text-[14px] font-medium text-[#1d1d1f] hover:underline">&larr; Kembali ke Sign In</a>
    </div>
</div>
