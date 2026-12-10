<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="eyebrow">Achievements</p>
                <h2 class="mt-1 font-display text-3xl font-bold uppercase tracking-wide text-cream">My badges</h2>
            </div>

            <span class="rounded-full border border-accent/40 bg-accent/10 px-4 py-1 font-display text-xs font-bold uppercase tracking-[0.2em] text-accent">
                {{ $badges->count() }} {{ \Illuminate\Support\Str::plural('badge', $badges->count()) }}
                &middot;
                {{ $subjectCount }} {{ \Illuminate\Support\Str::plural('subject', $subjectCount) }}
            </span>
        </div>
    </x-slot>

    @if (session('status'))
        <div class="mb-6 rounded-xl border border-accent/30 bg-accent/10 px-4 py-3 text-sm text-accent">
            {{ session('status') }}
        </div>
    @endif

    @if ($badges->isEmpty())
        <div class="card text-center">
            <p class="eyebrow">The shelf is empty</p>
            <h3 class="mt-2 font-display text-2xl font-bold uppercase tracking-wide text-cream">No badges yet</h3>
            <p class="mx-auto mt-2 max-w-xl text-sm text-sage">
                Finish a tutoring session and its badge lands here. Your tutor marks the session completed
                after it happens, and the badge records the subject, the tutor and the date.
            </p>
            <a href="{{ route('search.index') }}" class="mt-4 inline-block font-display text-xs font-bold uppercase tracking-[0.2em] text-accent hover:text-accent/80">
                Find a tutor &rarr;
            </a>
        </div>
    @else
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($badges as $earned)
                <div class="card flex gap-4">
                    {{-- Medal: subject code in a gold ring --}}
                    <div class="flex h-20 w-20 shrink-0 flex-col items-center justify-center rounded-full border-2 border-accent/50 bg-gradient-to-br from-accent/25 via-accent/10 to-transparent text-center shadow-[0_0_25px_rgba(245,197,24,0.15)]">
                        <span class="font-display text-[0.7rem] font-bold uppercase leading-tight tracking-[0.15em] text-accent">
                            {{ $earned->badge->subject->course_code }}
                        </span>
                        <span class="mt-0.5 text-sm text-accent">&#9733;</span>
                    </div>

                    <div class="min-w-0">
                        <p class="font-display text-[0.7rem] font-bold uppercase tracking-[0.25em] text-sage">
                            Session badge
                            @if (($perSubject[$earned->subject_id] ?? 0) > 1)
                                <span class="text-accent">&times;{{ $perSubject[$earned->subject_id] }}</span>
                            @endif
                        </p>

                        <h3 class="mt-1 font-display text-lg font-bold uppercase leading-tight tracking-wide text-cream">
                            {{ $earned->badge->subject->name }}
                        </h3>

                        <p class="mt-1 text-sm text-mint">from {{ $earned->tutor->name }}</p>

                        <p class="mt-2 text-xs text-sage">
                            {{ $earned->awarded_at->format('l, F j, Y') }}<br>
                            {{ $earned->awarded_at->format('g:i A') }}
                        </p>

                        <p class="mt-2 truncate border-t border-sage/10 pt-2 font-mono text-[0.7rem] text-sage">
                            {{ $earned->reference }}
                        </p>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="card mt-6">
            <p class="eyebrow">How badges work</p>
            <p class="mt-2 text-sm leading-relaxed text-sage">
                One badge for each subject, given the moment your tutor marks a session completed.
                Each badge keeps the subject, the tutor who ran the session, the date and time, and a
                reference code. Repeat a subject and the badge shows how many times you earned it.
            </p>
        </div>
    @endif
</x-app-layout>
