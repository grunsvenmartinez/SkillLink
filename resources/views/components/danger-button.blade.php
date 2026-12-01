<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center rounded-lg bg-red-600 px-4 py-2.5 font-display text-sm font-bold uppercase tracking-[0.15em] text-white transition duration-150 ease-in-out hover:bg-red-500 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 focus:ring-offset-panel']) }}>
    {{ $slot }}
</button>
