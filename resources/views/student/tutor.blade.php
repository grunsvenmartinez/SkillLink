<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="eyebrow">Tutor profile</p>
                <h2 class="mt-1 font-display text-3xl font-bold uppercase tracking-wide text-cream">{{ $tutor->name }}</h2>
                <p class="mt-1 text-sm text-mint">{{ $tutor->headline ?: 'Peer tutor' }}</p>
            </div>

            <a href="{{ route('search.index') }}" class="font-display text-xs font-bold uppercase tracking-[0.2em] text-accent hover:text-accent/80">
                &larr; Back to search
            </a>
        </div>
    </x-slot>

    <div class="grid gap-6 lg:grid-cols-5">
        <div class="space-y-6 lg:col-span-2">
            <div class="card">
                <p class="eyebrow">Rating</p>

                @if ($ratingCount > 0)
                    <p class="mt-2 font-display text-3xl font-bold text-accent">&#9733; {{ number_format($averageRating, 1) }}</p>
                    <p class="text-sm text-sage">from {{ $ratingCount }} {{ Str::plural('session', $ratingCount) }} rated</p>
                @else
                    <p class="mt-2 font-display text-xl font-bold uppercase tracking-wide text-cream">No ratings yet</p>
                    <p class="mt-1 text-sm text-sage">Ratings appear after completed sessions.</p>
                @endif
            </div>

            <div class="card">
                <p class="eyebrow">About</p>
                <p class="mt-3 whitespace-pre-line text-sm leading-relaxed text-sage">
                    {{ $tutor->bio ?: 'This tutor has not written an introduction yet.' }}
                </p>
            </div>

            <div class="card">
                <p class="eyebrow">Subjects</p>

                @if ($tutor->subjects->isEmpty())
                    <p class="mt-3 text-sm text-sage">No subjects listed yet.</p>
                @else
                    <ul class="mt-3 space-y-2">
                        @foreach ($tutor->subjects as $subject)
                            <li class="flex items-baseline justify-between gap-3 border-b border-sage/10 pb-2 last:border-0 last:pb-0">
                                <span class="font-display text-sm font-bold uppercase tracking-wider text-cream">{{ $subject->course_code }}</span>
                                <span class="text-right text-sm text-sage">{{ $subject->name }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>

        <div class="card lg:col-span-3">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <p class="eyebrow">Availability</p>
                    <h3 class="mt-2 font-display text-2xl font-bold uppercase tracking-wide text-cream">
                        {{ $slots->count() }} open {{ Str::plural('slot', $slots->count()) }}
                    </h3>
                </div>

                <span class="rounded-full border border-sage/20 px-3 py-1 text-xs uppercase tracking-[0.2em] text-sage">
                    Times shown in campus time
                </span>
            </div>

            @if ($slots->isEmpty())
                <p class="mt-4 rounded-xl border border-dashed border-sage/25 px-4 py-6 text-center text-sm text-sage">
                    {{ $tutor->name }} has no open slots right now.
                </p>
            @else
                <div class="mt-4 space-y-5">
                    @foreach ($groupedSlots as $day => $daySlots)
                        <div>
                            <p class="font-display text-xs font-bold uppercase tracking-[0.25em] text-sage">{{ $day }}</p>

                            <ul class="mt-2 flex flex-wrap gap-2">
                                @foreach ($daySlots as $slot)
                                    <li class="rounded-lg border border-sage/20 bg-ink/40 px-3 py-2">
                                        <span class="font-display text-sm font-bold uppercase tracking-wider text-cream">
                                            {{ $slot->starts_at->format('g:i A') }} – {{ $slot->ends_at->format('g:i A') }}
                                        </span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
