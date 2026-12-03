@props(['color' => 'gray', 'size' => 'sm'])

@php
    $colors = [
        'green' => 'bg-green-50 text-green-700',
        'red' => 'bg-red-50 text-red-700',
        'blue' => 'bg-blue-50 text-blue-700',
        'yellow' => 'bg-yellow-50 text-yellow-700',
        'gray' => 'bg-gray-100 text-gray-700',
    ];
    $sizes = ['xs' => 'px-2 py-0.5 text-[10px]', 'sm' => 'px-2.5 py-1 text-xs', 'md' => 'px-3 py-1.5 text-sm'];
@endphp

<span
    {{ $attributes->merge(['class' => 'inline-flex items-center rounded-full font-medium ' . ($colors[$color] ?? $colors['gray']) . ' ' . ($sizes[$size] ?? $sizes['sm'])]) }}>
    {{ $slot }}
</span>
