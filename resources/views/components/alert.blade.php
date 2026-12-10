@props(['type' => 'success'])

<div {{ $attributes->merge([
    'class' => 'mb-5 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800 break-words',
    'role' => 'status',
]) }}>
    {{ $slot }}
</div>
