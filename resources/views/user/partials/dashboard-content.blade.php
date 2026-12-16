<div class="mx-auto w-full max-w-[1024px] space-y-8 px-5 py-10 sm:py-14">
    <section class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#6e6e73]">{{ __('Customer dashboard') }}</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight sm:text-4xl">{{ __('Good to see you,') }}
                {{ auth()->user()?->name ?? 'there' }}.</h1>
            <p class="mt-2 text-sm text-[#6e6e73]">{{ __('Manage your orders, profile, and favorite shoe collection.') }}</p>
        </div>
        <a href="{{ route('home') }}#collection"
            class="inline-flex items-center justify-center rounded-full bg-[#1d1d1f] px-5 py-3 text-sm font-medium text-white transition hover:bg-black">{{ __('Explore collection') }} <span class="ml-2">&rarr;</span></a>
    </section>

    <section class="grid gap-4 sm:grid-cols-3">
        <a href="{{ route('user.orders.index') }}"
            class="rounded-2xl border border-[#d2d2d7]/60 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
            <p class="text-xs text-[#6e6e73]">{{ __('Active orders') }}</p>
            <p class="mt-3 text-3xl font-semibold">1</p>
            <p class="mt-2 text-xs font-medium text-[#248a3d]">{{ __('On the way') }} &rarr;</p>
        </a>
        <a href="{{ route('user.orders.index') }}"
            class="rounded-2xl border border-[#d2d2d7]/60 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
            <p class="text-xs text-[#6e6e73]">{{ __('Total orders') }}</p>
            <p class="mt-3 text-3xl font-semibold">3</p>
            <p class="mt-2 text-xs text-[#6e6e73]">{{ __('View order history') }} &rarr;</p>
        </a>
        <a href="{{ route('profile') }}"
            class="rounded-2xl border border-[#d2d2d7]/60 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
            <p class="text-xs text-[#6e6e73]">{{ __('Account profile') }}</p>
            <p class="mt-3 truncate text-lg font-semibold">{{ auth()->user()?->email }}</p>
            <p class="mt-2 text-xs font-medium text-[#1d1d1f]">{{ __('Edit profile') }} &rarr;</p>
        </a>
    </section>

    <section class="grid gap-6 lg:grid-cols-[1.35fr_1fr]">
        <div class="rounded-3xl border border-[#d2d2d7]/60 bg-white p-6 shadow-sm sm:p-7">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#248a3d]">{{ __('On the way') }}</p>
                    <h2 class="mt-2 text-xl font-semibold">HayShoes Air Pro</h2>
                    <p class="mt-1 text-sm text-[#6e6e73]">Order #HS-2041 · {{ __('Size') }} 42</p>
                </div><span
                    class="rounded-full bg-[#e8f8ed] px-3 py-1 text-xs font-medium text-[#1e7e34]">Shipped</span>
            </div>
            <div class="mt-8 flex items-center">
                <div class="flex h-8 w-8 items-center justify-center rounded-full bg-[#1d1d1f] text-xs text-white">&#10003;
                </div>
                <div class="h-1 flex-1 bg-[#1d1d1f]"></div>
                <div class="flex h-8 w-8 items-center justify-center rounded-full bg-[#1d1d1f] text-xs text-white">&#10003;
                </div>
                <div class="h-1 flex-1 bg-[#1d1d1f]"></div>
                <div class="flex h-8 w-8 items-center justify-center rounded-full bg-[#1d1d1f] text-xs text-white">&#10003;
                </div>
                <div class="h-1 flex-1 bg-[#d2d2d7]"></div>
                <div class="h-8 w-8 rounded-full border-2 border-[#d2d2d7] bg-white"></div>
            </div>
            <div class="mt-3 flex justify-between text-[11px] text-[#6e6e73]">
                <span>Paid</span><span>Processing</span><span>Shipped</span><span>Delivered</span></div>
            <a href="{{ route('user.orders.index') }}"
                class="mt-7 inline-flex text-sm font-medium hover:underline">{{ __('Track order') }} &rarr;</a>
        </div>
        <div class="rounded-3xl bg-[#1d1d1f] p-6 text-white shadow-sm sm:p-7">
            <p class="text-xs font-semibold uppercase tracking-wider text-white/60">{{ __('Need help?') }}</p>
            <h2 class="mt-3 text-2xl font-semibold">{{ __('We’re here for you.') }}</h2>
            <p class="mt-3 text-sm leading-relaxed text-white/65">{{ __('Have questions about sizing, custom shoes, or orders?') }}</p><a href="mailto:hello@hayshoes.test"
                class="mt-7 inline-flex rounded-full bg-white px-4 py-2.5 text-sm font-medium text-[#1d1d1f] hover:bg-[#f5f5f7]">{{ __('Contact support') }}</a>
        </div>
    </section>

    <section>
        <div class="mb-4 flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold tracking-tight">{{ __('Saved for later') }}</h2>
                <p class="mt-1 text-sm text-[#6e6e73]">{{ __('Collections that might suit you.') }}</p>
            </div><a href="{{ route('home') }}#collection" class="text-sm font-medium hover:underline">{{ __('View all') }} &rarr;</a>
        </div>
        <div class="grid gap-4 sm:grid-cols-2"><a href="{{ route('shoes.show', 'hayshoes-studio-low') }}"
                class="rounded-2xl border border-[#d2d2d7]/60 bg-white p-5 transition hover:-translate-y-0.5 hover:shadow-md">
                <p class="text-xs uppercase tracking-wider text-[#6e6e73]">{{ __('Lifestyle') }}</p>
                <h3 class="mt-2 font-semibold">HayShoes Studio Low</h3>
                <p class="mt-1 text-sm text-[#6e6e73]">Rp 1.499.000</p>
            </a><a href="{{ route('shoes.show', 'hayshoes-apex-carbon') }}"
                class="rounded-2xl border border-[#d2d2d7]/60 bg-white p-5 transition hover:-translate-y-0.5 hover:shadow-md">
                <p class="text-xs uppercase tracking-wider text-[#6e6e73]">{{ __('Running') }}</p>
                <h3 class="mt-2 font-semibold">HayShoes Apex Carbon</h3>
                <p class="mt-1 text-sm text-[#6e6e73]">Rp 2.799.000</p>
            </a></div>
    </section>
</div>
