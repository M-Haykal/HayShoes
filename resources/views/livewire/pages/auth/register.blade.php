<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component {
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Handle an incoming registration request.
     */
    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        event(new Registered(($user = User::create($validated))));

        Auth::login($user);

        $this->redirect(route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<x-guest-layout>
    <div>
        <div class="text-center mb-8">
            <h1 class="text-[28px] sm:text-[32px] font-semibold tracking-tight text-[#1d1d1f] leading-tight">
                Create Your Account
            </h1>
            <p class="mt-2 text-[15px] text-[#6e6e73]">
                One {{ config('app.name', 'HayShoes') }} account for everything in the store.
            </p>
        </div>

        <form wire:submit="register" class="space-y-4">
            <!-- Name -->
            <div>
                <x-apple-input wire:model="name" id="name" name="name" type="text" label="{{ __('Name') }}"
                    :has-error="$errors->has('name')" required autofocus autocomplete="name" />
                <x-input-error :messages="$errors->get('name')" class="mt-1.5 text-[13px] text-[#ff3b30]" />
            </div>

            <!-- Email Address -->
            <div>
                <x-apple-input wire:model="email" id="email" name="email" type="email"
                    label="{{ __('Email') }}" :has-error="$errors->has('email')" required autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-[13px] text-[#ff3b30]" />
            </div>

            <!-- Password -->
            <div>
                <x-apple-input wire:model="password" id="password" name="password" type="password"
                    label="{{ __('Password') }}" :has-error="$errors->has('password')" :has-toggle="true" required
                    autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-[13px] text-[#ff3b30]" />
            </div>

            <!-- Confirm Password -->
            <div>
                <x-apple-input wire:model="password_confirmation" id="password_confirmation"
                    name="password_confirmation" type="password" label="{{ __('Confirm Password') }}" :has-error="$errors->has('password_confirmation')"
                    :has-toggle="true" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5 text-[13px] text-[#ff3b30]" />
            </div>

            <p class="text-[12px] leading-relaxed text-[#6e6e73] text-center pt-1">
                Your {{ config('app.name', 'HayShoes') }} account information is used to sign you in securely and manage
                your orders.
            </p>

            <!-- Submit Button -->
            <div class="pt-1">
                <button type="submit"
                    class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-[#1d1d1f] px-5 py-3.5 text-[16px] font-medium text-white shadow-sm hover:bg-[#000000] active:scale-[0.99] focus:outline-none focus:ring-4 focus:ring-[#1d1d1f]/25 transition-all duration-150 disabled:opacity-60">
                <span>{{ __('Create Account') }}</span>
                <span class="hidden">
                        <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor"
                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                            </path>
                        </svg>
                        Creating Account...
                    </span>
                </button>
            </div>
        </form>

        <div class="mt-8 pt-6 border-t border-[#d2d2d7]/60 text-center">
            <p class="text-[14px] text-[#6e6e73]">
                {{ __('Already registered?') }}
                <a href="{{ route('login') }}" wire:navigate class="text-[#1d1d1f] hover:underline font-medium">
                    Sign in &rarr;
                </a>
            </p>
        </div>
    </div>
</x-guest-layout>
