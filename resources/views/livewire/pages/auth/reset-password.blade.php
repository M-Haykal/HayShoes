<?php

use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    #[Locked]
    public string $token = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Mount the component.
     */
    public function mount(string $token): void
    {
        $this->token = $token;

        $this->email = request()->string('email');
    }

    /**
     * Reset the password for the given user.
     */
    public function resetPassword(): void
    {
        $this->validate([
            'token' => ['required'],
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        // Here we will attempt to reset the user's password. If it is successful we
        // will update the password on an actual user model and persist it to the
        // database. Otherwise we will parse the error and return the response.
        $status = Password::reset(
            $this->only('email', 'password', 'password_confirmation', 'token'),
            function ($user) {
                $user->forceFill([
                    'password' => Hash::make($this->password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        // If the password was successfully reset, we will redirect the user back to
        // the application's home authenticated view. If there is an error we can
        // redirect them back to where they came from with their error message.
        if ($status != Password::PASSWORD_RESET) {
            $this->addError('email', __($status));

            return;
        }

        Session::flash('status', __($status));

        $this->redirectRoute('login', navigate: true);
    }
}; ?>

<div>
    <div class="mb-8 text-center">
        <h1 class="text-[28px] sm:text-[32px] font-semibold tracking-tight text-[#1d1d1f] leading-tight">
            Create New Password
        </h1>
        <p class="mt-2 text-[15px] leading-relaxed text-[#6e6e73]">
            Buat password baru yang aman untuk akun HayShoes kamu.
        </p>
    </div>

    <form wire:submit="resetPassword" class="space-y-4">
        <!-- Email Address -->
        <div>
            <x-apple-input wire:model="email" id="email" name="email" type="email" label="Email" required autofocus autocomplete="username" :has-error="$errors->has('email')" />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-[13px] text-[#ff3b30]" />
        </div>

        <!-- Password -->
        <div>
            <x-apple-input wire:model="password" id="password" name="password" type="password" label="Password Baru" required autocomplete="new-password" :has-toggle="true" :has-error="$errors->has('password')" />
            <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-[13px] text-[#ff3b30]" />
        </div>

        <!-- Confirm Password -->
        <div>
            <x-apple-input wire:model="password_confirmation" id="password_confirmation" name="password_confirmation" type="password" label="Konfirmasi Password" required autocomplete="new-password" :has-toggle="true" :has-error="$errors->has('password_confirmation')" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5 text-[13px] text-[#ff3b30]" />
        </div>

        <div class="pt-2">
            <button type="submit" class="w-full inline-flex items-center justify-center rounded-xl bg-[#1d1d1f] px-5 py-3.5 text-[16px] font-medium text-white shadow-sm hover:bg-black focus:outline-none focus:ring-4 focus:ring-[#1d1d1f]/25 transition-all">
                Simpan Password Baru
            </button>
        </div>
    </form>
</div>
