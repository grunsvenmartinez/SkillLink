@props(['href'])

<a {{ $attributes->merge(['href' => $href, 'class' => 'block w-full px-4 py-2 text-start text-sm leading-5 text-mint transition duration-150 ease-in-out hover:bg-ink/60 hover:text-cream focus:bg-ink/60 focus:text-cream focus:outline-none']) }}>
    {{ $slot }}
</a>
