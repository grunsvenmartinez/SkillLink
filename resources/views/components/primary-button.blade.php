<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center rounded-lg bg-accent px-5 py-2.5 font-display text-sm font-bold uppercase tracking-[0.15em] text-ink transition duration-150 ease-in-out hover:bg-accent/90 focus:outline-none focus:ring-2 focus:ring-accent focus:ring-offset-2 focus:ring-offset-panel disabled:opacity-50']) }}>
    {{ $slot }}
</button>
