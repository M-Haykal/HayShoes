@props([
    'id',
    'label',
    'type' => 'text',
    'hasError' => false,
    'hasToggle' => false,
])

@php
    $inputClasses = 'peer w-full rounded-xl border bg-white px-3.5 pt-5 pb-1.5 text-[14px] leading-tight text-[#1d1d1f] placeholder-transparent transition-all duration-150 focus:outline-none focus:ring-4 ' .
        ($hasToggle ? 'pr-11 ' : '') .
        ($hasError
            ? 'border-[#ff3b30] bg-[#fff2f4]/40 focus:border-[#ff3b30] focus:ring-[#ff3b30]/15'
            : 'border-[#d2d2d7] hover:border-[#86868b] focus:border-[#1d1d1f] focus:ring-[#1d1d1f]/15');
@endphp

<div @if ($hasToggle) x-data="{ show: false }" @endif class="relative">
    <input
        id="{{ $id }}"
        @if ($hasToggle)
            :type="show ? 'text' : 'password'"
        @else
            type="{{ $type }}"
        @endif
        placeholder=" "
        {{ $attributes->merge(['class' => $inputClasses]) }}
    />

    <label
        for="{{ $id }}"
        class="pointer-events-none absolute left-3.5 top-1.5 text-[10px] font-medium text-[#6e6e73] transition-all duration-150 peer-placeholder-shown:top-3 peer-placeholder-shown:text-[14px] peer-placeholder-shown:font-normal peer-placeholder-shown:text-[#86868b] peer-focus:top-1.5 peer-focus:text-[10px] peer-focus:font-medium peer-focus:text-[#1d1d1f]"
    >
        {{ $label }}
    </label>

    @if ($hasToggle)
        <button
            type="button"
            @click="show = !show"
            class="absolute right-3.5 top-1/2 -translate-y-1/2 p-1 text-[#86868b] hover:text-[#1d1d1f] focus:outline-none transition-colors"
            :aria-label="show ? 'Hide password' : 'Show password'"
        >
            <svg x-show="!show" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
            </svg>
            <svg x-show="show" x-cloak class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
            </svg>
        </button>
    @endif
</div>
