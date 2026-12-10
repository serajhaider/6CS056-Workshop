@props(['label', 'name', 'value' => null])

<div {{ $attributes->only('class')->merge(['class' => 'grid gap-2']) }}>
    <label for="{{ $name }}" class="text-sm font-semibold text-gray-800">{{ $label }}</label>
    <textarea
        id="{{ $name }}"
        name="{{ $name }}"
        {{ $attributes->except(['class', 'label', 'name', 'value'])->merge([
            'class' => 'block w-full resize-y rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500',
        ]) }}
    >{{ old($name, $value) }}</textarea>
    @error($name)
        <p class="text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
