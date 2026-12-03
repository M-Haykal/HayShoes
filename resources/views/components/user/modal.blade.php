@props(['show' => false, 'title' => null, 'maxWidth' => 'md'])

@php
    $widths = ['sm' => 'max-w-sm', 'md' => 'max-w-md', 'lg' => 'max-w-lg', 'xl' => 'max-w-xl'];
@endphp

<div x-data="{ open: @js($show) }" x-cloak x-show="open"
    x-on:open-user-modal.window="if ($event.detail === '{{ $attributes->get('name') }}') open = true"
    x-on:close-user-modal.window="open = false" x-on:keydown.escape.window="open = false"
    class="fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true">
    <div x-show="open" x-transition.opacity x-on:click="open = false" class="absolute inset-0 bg-black/50"></div>
    <div x-show="open" x-transition
        class="relative w-full {{ $widths[$maxWidth] ?? $widths['md'] }} rounded-2xl bg-white p-6 shadow-2xl">
        @if ($title)
            <div class="mb-4 flex items-center justify-between gap-4">
                <h2 class="text-lg font-semibold text-gray-900">{{ $title }}</h2>
                <button type="button" x-on:click="open = false"
                    class="text-2xl leading-none text-gray-500 hover:text-gray-900" aria-label="Close">&times;</button>
            </div>
        @endif
        {{ $slot }}
    </div>
</div>
