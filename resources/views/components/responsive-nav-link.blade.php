@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full border-l-4 border-accent bg-ink/40 py-2 pe-4 ps-3 text-start text-base font-medium text-cream focus:outline-none transition duration-150 ease-in-out'
            : 'block w-full border-l-4 border-transparent py-2 pe-4 ps-3 text-start text-base font-medium text-sage hover:border-sage/40 hover:bg-ink/40 hover:text-cream focus:outline-none transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
