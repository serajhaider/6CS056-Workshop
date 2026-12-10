@props(['label', 'name', 'type' => 'text', 'value' => null])

<div {{ $attributes->only('class')->merge(['class' => 'grid gap-2']) }}>
    <label for="{{ $name }}" class="text-sm font-semibold text-gray-800">{{ $label }}</label>
    <input
        id="{{ $name }}"
        name="{{ $name }}"
        type="{{ $type }}"
        value="{{ old($name, $value) }}"
        {{ $attributes->except(['class', 'label', 'name', 'type', 'value'])->merge([
            'class' => 'block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500',
        ]) }}
    >
    @error($name)
        <p class="text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
