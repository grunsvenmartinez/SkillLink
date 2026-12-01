@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'mb-6 flex items-start gap-3 rounded-xl border border-accent/30 bg-accent/10 px-4 py-3 text-sm text-cream']) }}>
        <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-accent"></span>
        <span>{{ $status }}</span>
    </div>
@endif
