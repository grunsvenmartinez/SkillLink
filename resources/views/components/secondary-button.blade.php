<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center justify-center rounded-lg border border-sage/30 bg-transparent px-4 py-2.5 font-display text-sm font-bold uppercase tracking-[0.15em] text-mint transition duration-150 ease-in-out hover:border-accent/60 hover:text-cream focus:outline-none focus:ring-2 focus:ring-accent/60 focus:ring-offset-2 focus:ring-offset-panel disabled:opacity-50']) }}>
    {{ $slot }}
</button>
