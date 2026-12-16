<x-guest-layout>
    <div class="text-center mb-5">
        <h1 class="text-[24px] sm:text-[28px] font-semibold tracking-tight text-[#1d1d1f] leading-tight">
            Create Your Account
        </h1>
        <p class="mt-1.5 text-[14px] text-[#6e6e73]">
            One {{ config('app.name', 'HayShoes') }} account for everything in the store.
        </p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-3">
        @csrf

        <!-- Name -->
        <div>
            <x-apple-input
                id="name"
                name="name"
                type="text"
                label="{{ __('Name') }}"
                :value="old('name')"
                :has-error="$errors->has('name')"
                required
                autofocus
                autocomplete="name"
            />
            <x-input-error :messages="$errors->get('name')" class="mt-1.5 text-[13px] text-[#ff3b30]" />
        </div>

        <!-- Email Address -->
        <div>
            <x-apple-input
                id="email"
                name="email"
                type="email"
                label="{{ __('Email') }}"
                :value="old('email')"
                :has-error="$errors->has('email')"
                required
                autocomplete="username"
            />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-[13px] text-[#ff3b30]" />
        </div>

        <!-- Password -->
        <div>
            <x-apple-input
                id="password"
                name="password"
                type="password"
                label="{{ __('Password') }}"
                :has-error="$errors->has('password')"
                :has-toggle="true"
                required
                autocomplete="new-password"
            />
            <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-[13px] text-[#ff3b30]" />
        </div>

        <!-- Confirm Password -->
        <div>
            <x-apple-input
                id="password_confirmation"
                name="password_confirmation"
                type="password"
                label="{{ __('Confirm Password') }}"
                :has-error="$errors->has('password_confirmation')"
                :has-toggle="true"
                required
                autocomplete="new-password"
            />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5 text-[13px] text-[#ff3b30]" />
        </div>

        <p class="text-[11px] leading-relaxed text-[#6e6e73] text-center pt-0.5">
            Your {{ config('app.name', 'HayShoes') }} account information is used to sign you in securely and manage your orders.
        </p>

        <!-- Submit Button -->
        <div class="pt-0.5">
            <button
                type="submit"
                class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-[#1d1d1f] px-5 py-3 text-[15px] font-medium text-white shadow-sm hover:bg-[#000000] active:scale-[0.99] focus:outline-none focus:ring-4 focus:ring-[#1d1d1f]/25 transition-all duration-150"
            >
                {{ __('Create Account') }}
            </button>
        </div>
    </form>

    <div class="mt-5 pt-4 border-t border-[#d2d2d7]/60 text-center">
        <p class="text-[13px] text-[#6e6e73]">
            {{ __('Already registered?') }}
            <a href="{{ route('login') }}" wire:navigate class="text-[#1d1d1f] hover:underline font-medium">
                Sign in &rarr;
            </a>
        </p>
    </div>
</x-guest-layout>
