@props([
    'color' => 'dark',
    'size' => 'md',
    'variant' => 'solid',
    'type' => 'button',
])

@php
    $colors =
        [
            'dark' =>
                $variant === 'outline'
                    ? 'border-[#1d1d1f] text-[#1d1d1f] hover:bg-[#1d1d1f] hover:text-white'
                    : 'bg-[#1d1d1f] text-white hover:bg-black',
            'green' =>
                $variant === 'outline'
                    ? 'border-green text-green-700 hover:bg-green-50'
                    : 'bg-green text-white hover:bg-green-700',
            'red' =>
                $variant === 'outline'
                    ? 'border-red text-red-700 hover:bg-red-50'
                    : 'bg-red text-white hover:bg-red-700',
            'blue' =>
                $variant === 'outline'
                    ? 'border-blue text-blue-700 hover:bg-blue-50'
                    : 'bg-blue text-white hover:bg-blue-700',
            'yellow' =>
                $variant === 'outline'
                    ? 'border-yellow text-yellow-700 hover:bg-yellow-50'
                    : 'bg-yellow text-[#212529] hover:bg-yellow-700',
            'gray' =>
                $variant === 'outline'
                    ? 'border-gray-300 text-gray-700 hover:bg-gray-50'
                    : 'bg-gray text-white hover:bg-gray-700',
        ][$color] ?? 'bg-[#1d1d1f] text-white hover:bg-black';

    $sizes =
        [
            'xs' => 'px-2.5 py-1 text-xs',
            'sm' => 'px-3 py-1.5 text-sm',
            'md' => 'px-4 py-2 text-sm',
            'lg' => 'px-5 py-2.5 text-base',
            'xl' => 'px-6 py-3 text-lg',
        ][$size] ?? 'px-4 py-2 text-sm';
@endphp

<button type="{{ $type }}"
    {{ $attributes->merge(['class' => "inline-flex items-center justify-center gap-2 rounded-xl border border-transparent font-medium transition focus:outline-none focus:ring-2 focus:ring-black/20 disabled:cursor-not-allowed disabled:opacity-50 {$colors} {$sizes}"]) }}>
    {{ $slot }}
</button>
