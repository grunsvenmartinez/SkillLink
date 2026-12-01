<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="eyebrow">Student dashboard</p>
                <h2 class="mt-1 font-display text-3xl font-bold uppercase tracking-wide text-cream">Find a tutor</h2>
            </div>

            <span class="rounded-full border border-accent/40 bg-accent/10 px-4 py-1 font-display text-xs font-bold uppercase tracking-[0.2em] text-accent">
                {{ $tutors->count() }} {{ Str::plural('tutor', $tutors->count()) }}
            </span>
        </div>
    </x-slot>

    <form method="GET" action="{{ route('search.index') }}" class="card">
        <x-input-label for="q" :value="__('Course code or subject name')" />

        <div class="mt-2 flex flex-col gap-3 sm:flex-row">
            <x-text-input id="q" name="q" type="search" class="block w-full"
                            :value="$term"
                            placeholder="Try CS101, IT210 or Calculus"
                            autofocus />

            <div class="flex gap-2">
                <x-primary-button>{{ __('Search') }}</x-primary-button>

                @if ($term !== '')
                    <a href="{{ route('search.index') }}"
                        class="inline-flex items-center justify-center rounded-lg border border-sage/30 px-4 py-2.5 font-display text-sm font-bold uppercase tracking-[0.15em] text-mint transition hover:border-accent/60 hover:text-cream">
                        Clear
                    </a>
                @endif
            </div>
        </div>

        <p class="mt-2 text-xs text-sage">Matches either the course code or the subject name.</p>
    </form>

    @if ($subjects->isNotEmpty())
        <div class="mt-6">
            <p class="eyebrow">
                {{ $term === '' ? 'Browse subjects' : $subjects->count().' '.Str::plural('subject', $subjects->count()).' matched' }}
            </p>

            <div class="mt-3 flex flex-wrap gap-2">
                @foreach ($subjects as $subject)
                    <a href="{{ route('search.index', ['q' => $subject->course_code]) }}"
                        class="rounded-lg border border-sage/20 bg-panel px-3 py-2 text-xs transition hover:border-accent/50">
                        <span class="font-display font-bold uppercase tracking-wider text-cream">{{ $subject->course_code }}</span>
                        <span class="ms-1 text-sage">{{ $subject->name }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    <div class="mt-8">
        @if ($term !== '' && $subjects->isEmpty())
            <div class="card text-center">
                <p class="eyebrow">No match</p>
                <h3 class="mt-2 font-display text-2xl font-bold uppercase tracking-wide text-cream">
                    No subject matches &ldquo;{{ $term }}&rdquo;
                </h3>
                <p class="mt-2 text-sm text-sage">Check the course code, or clear the search to browse every subject.</p>
            </div>
        @elseif ($tutors->isEmpty())
            <div class="card text-center">
                <p class="eyebrow">No tutors yet</p>
                <h3 class="mt-2 font-display text-2xl font-bold uppercase tracking-wide text-cream">
                    No tutor is listed for {{ $subjects->count() === 1 ? $subjects->first()->course_code : 'these subjects' }}
                </h3>
                <p class="mt-2 text-sm text-sage">
                    Try another subject, or check back once a peer tutor lists it.
                </p>
            </div>
        @else
            <div class="grid gap-6 md:grid-cols-2">
                @foreach ($tutors as $tutor)
                    <a href="{{ route('tutors.show', $tutor) }}" class="card block transition duration-150 hover:border-accent/40">
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex items-start gap-3">
                                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full border border-accent/40 bg-accent/10 font-display text-sm font-bold uppercase text-accent">
                                    {{ $tutor->initials() }}
                                </span>

                                <div>
                                    <h3 class="font-display text-xl font-bold uppercase tracking-wide text-cream">{{ $tutor->name }}</h3>
                                    <p class="mt-0.5 text-sm text-mint">{{ $tutor->headline ?: 'Peer tutor' }}</p>
                                </div>
                            </div>

                            <div class="shrink-0 text-right">
                                @if ($tutor->ratings_count > 0)
                                    <p class="font-display text-lg font-bold text-accent">&#9733; {{ number_format($tutor->average_rating, 1) }}</p>
                                    <p class="text-xs text-sage">{{ $tutor->ratings_count }} {{ Str::plural('review', $tutor->ratings_count) }}</p>
                                @else
                                    <p class="text-xs uppercase tracking-wider text-sage">No ratings yet</p>
                                @endif
                            </div>
                        </div>

                        <ul class="mt-4 flex flex-wrap gap-2">
                            @foreach ($tutor->subjects as $subject)
                                <li class="rounded-md border px-2.5 py-1 text-[11px] font-bold uppercase tracking-wider {{ in_array($subject->id, $matchedSubjectIds) ? 'border-accent/50 bg-accent/10 text-accent' : 'border-sage/20 text-sage' }}">
                                    {{ $subject->course_code }}
                                </li>
                            @endforeach
                        </ul>

                        <div class="mt-4 flex items-center justify-between border-t border-sage/10 pt-3">
                            <p class="text-xs uppercase tracking-wider {{ $tutor->open_slots_count > 0 ? 'text-mint' : 'text-sage' }}">
                                {{ $tutor->open_slots_count }} open {{ Str::plural('slot', $tutor->open_slots_count) }}
                            </p>

                            <span class="font-display text-xs font-bold uppercase tracking-[0.2em] text-accent">View availability &rarr;</span>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</x-app-layout>
