<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component {
    public LoginForm $form;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<x-guest-layout>
    <div>
        <div class="text-center mb-8">
            <h1 class="text-[28px] sm:text-[32px] font-semibold tracking-tight text-[#1d1d1f] leading-tight">
                Sign in to {{ config('app.name', 'HayShoes') }}
            </h1>
            <p class="mt-2 text-[15px] text-[#6e6e73]">
                Sign in for faster checkout and order tracking.
            </p>
        </div>

        <!-- Session Status -->
        @if (session('status'))
            <div
                class="mb-5 rounded-xl bg-[#e8f8ed] border border-[#248a3d]/20 px-4 py-3 text-[13px] font-medium text-[#1e7e34] text-center">
                {{ session('status') }}
            </div>
        @endif

        <form wire:submit="login" class="space-y-4">
            <!-- Email Address -->
            <div>
                <x-apple-input wire:model="form.email" id="email" name="email" type="email"
                    label="{{ __('Email') }}" :has-error="$errors->has('form.email')" required autofocus autocomplete="username" />
                <x-input-error :messages="$errors->get('form.email')" class="mt-1.5 text-[13px] text-[#ff3b30]" />
            </div>

            <!-- Password -->
            <div>
                <x-apple-input wire:model="form.password" id="password" name="password" type="password"
                    label="{{ __('Password') }}" :has-error="$errors->has('form.password')" :has-toggle="true" required
                    autocomplete="current-password" />
                <x-input-error :messages="$errors->get('form.password')" class="mt-1.5 text-[13px] text-[#ff3b30]" />
            </div>

            <!-- Remember Me & Forgot Password -->
            <div class="flex items-center justify-between pt-1">
                <label for="remember" class="inline-flex items-center cursor-pointer select-none">
                    <input wire:model="form.remember" id="remember" type="checkbox" name="remember"
                        class="h-4 w-4 rounded border-[#d2d2d7] text-[#1d1d1f] focus:ring-[#1d1d1f]/30 transition-colors">
                    <span class="ms-2 text-[13px] text-[#6e6e73]">{{ __('Remember me') }}</span>
                </label>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" wire:navigate
                        class="text-[13px] text-[#1d1d1f] hover:underline focus:outline-none focus:ring-2 focus:ring-[#1d1d1f]/30 rounded">
                        {{ __('Forgot your password?') }}
                    </a>
                @endif
            </div>

            <!-- Submit Button -->
            <div class="pt-2">
                <button type="submit"
                    class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-[#1d1d1f] px-5 py-3.5 text-[16px] font-medium text-white shadow-sm hover:bg-[#000000] active:scale-[0.99] focus:outline-none focus:ring-4 focus:ring-[#1d1d1f]/25 transition-all duration-150">
                    {{ __('Sign In') }}
                </button>
            </div>
        </form>

        @if (Route::has('register'))
            <div class="mt-8 pt-6 border-t border-[#d2d2d7]/60 text-center">
                <p class="text-[14px] text-[#6e6e73]">
                    Don't have a {{ config('app.name', 'HayShoes') }} Account?
                    <a href="{{ route('register') }}" wire:navigate class="text-[#1d1d1f] hover:underline font-medium">
                        Create yours now &rarr;
                    </a>
                </p>
            </div>
        @endif
    </div>
</x-guest-layout>
