@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'rounded-lg border-sage/25 bg-ink/50 text-cream placeholder-sage/50 shadow-sm focus:border-accent focus:ring-accent']) }}>
