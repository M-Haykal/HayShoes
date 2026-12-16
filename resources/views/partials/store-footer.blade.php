<footer class="border-t border-[#d2d2d7]/60 bg-[#f5f5f7] px-5 py-10">
    <div class="mx-auto grid max-w-[1024px] gap-8 sm:grid-cols-2">
        <div>
            <p class="text-sm font-semibold text-[#1d1d1f]">{{ __('Secure and easy payments') }}</p>
            <p class="mt-2 max-w-md text-xs leading-relaxed text-[#6e6e73]">
                {{ __('Available payment options will be shown at checkout. Please verify payment details and status on your orders page before completing a transaction.') }}
            </p>
        </div>
        <div>
            <p class="text-sm font-semibold text-[#1d1d1f]">{{ __('Payment methods') }}</p>
            <div class="mt-3 flex flex-wrap gap-2 text-[11px] font-medium text-[#4b4b50]">
                <span class="rounded-lg border border-[#d2d2d7] bg-white px-3 py-2">Virtual Account</span>
                <span class="rounded-lg border border-[#d2d2d7] bg-white px-3 py-2">E-Wallet</span>
                <span class="rounded-lg border border-[#d2d2d7] bg-white px-3 py-2">{{ __('Credit/debit card') }}</span>
                <span class="rounded-lg border border-[#d2d2d7] bg-white px-3 py-2">QRIS</span>
            </div>
            <p class="mt-2 text-[11px] text-[#86868b]">{{ __('Method availability follows checkout options.') }}</p>
        </div>
    </div>
    <div
        class="mx-auto mt-8 flex max-w-[1024px] flex-col justify-between gap-2 border-t border-[#d2d2d7]/60 pt-5 text-[11px] text-[#6e6e73] sm:flex-row">
        <p>Copyright &copy; {{ date('Y') }} {{ config('app.name', 'HayShoes') }}. All rights reserved.</p>
        <p>{{ __('Designed for effortless shopping.') }}</p>
    </div>
</footer>
