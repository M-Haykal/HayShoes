@props(['label' => null, 'error' => null, 'hint' => null])

<div {{ $attributes->only('class')->merge(['class' => 'space-y-1.5']) }}>
    @if ($label)
        <label @if ($attributes->has('id')) for="{{ $attributes->get('id') }}" @endif
            class="block text-sm font-medium text-gray-900">
            {{ $label }}
        </label>
    @endif
    <input
        {{ $attributes->except('class')->merge(['class' => 'block w-full rounded-xl border-gray-300 bg-white px-3.5 py-2.5 text-sm text-gray-900 shadow-sm placeholder:text-gray-500 focus:border-green focus:ring-green']) }}>
    @if ($error)
        <p class="text-sm text-red-700">{{ $error }}</p>
    @elseif ($hint)
        <p class="text-xs text-gray-500">{{ $hint }}</p>
    @endif
</div>
