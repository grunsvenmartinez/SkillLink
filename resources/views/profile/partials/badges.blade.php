@if (Auth::user()->isStudent())
    <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
        <div class="card">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div>
                    <p class="eyebrow">Achievements</p>
                    <h3 class="mt-2 font-display text-2xl font-bold uppercase tracking-wide text-cream">Badge shelf</h3>
                </div>

                <a href="{{ route('badges.index') }}" class="font-display text-xs font-bold uppercase tracking-[0.2em] text-accent hover:text-accent/80">
                    All badges &rarr;
                </a>
            </div>

            @if ($badges->isEmpty())
                <p class="mt-4 rounded-xl border border-dashed border-sage/25 px-4 py-6 text-center text-sm text-sage">
                    No badges yet. Finish a tutoring session and its badge appears here.
                </p>
            @else
                <div class="mt-4 grid gap-3 sm:grid-cols-2">
                    @foreach ($badges as $earned)
                        <div class="flex items-center gap-3 rounded-xl border border-sage/15 bg-ink/30 p-3">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full border-2 border-accent/50 bg-accent/10">
                                <span class="font-display text-[0.6rem] font-bold uppercase tracking-[0.1em] text-accent">
                                    {{ $earned->badge->subject->course_code }}
                                </span>
                            </div>

                            <div class="min-w-0">
                                <p class="truncate font-display text-sm font-bold uppercase tracking-wider text-cream">
                                    {{ $earned->badge->subject->name }}
                                </p>
                                <p class="truncate text-xs text-sage">
                                    {{ $earned->tutor->name }} &middot; {{ $earned->awarded_at->format('M j, Y') }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endif
