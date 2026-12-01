@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-display text-xs uppercase tracking-[0.2em] text-sage']) }}>
    {{ $value ?? $slot }}
</label>
