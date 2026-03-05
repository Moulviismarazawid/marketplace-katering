@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-semibold text-sm mb-2']) }} style="color: #3E3F29">
    {{ $value ?? $slot }}
</label>
