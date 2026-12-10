<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="eyebrow">Tutor tools</p>
                <h2 class="mt-1 font-display text-3xl font-bold uppercase tracking-wide text-cream">Sessions</h2>
            </div>

            <span class="rounded-full border border-accent/40 bg-accent/10 px-4 py-1 font-display text-xs font-bold uppercase tracking-[0.2em] text-accent">
                {{ $scheduled->count() }} scheduled
            </span>
        </div>
    </x-slot>

    @if ($errors->any())
        <div class="mb-6 rounded-xl border border-red-400/30 bg-red-500/10 px-4 py-3 text-sm text-red-200">
            <ul class="space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <p class="eyebrow">Scheduled</p>
        <h3 class="mt-2 font-display text-2xl font-bold uppercase tracking-wide text-cream">Waiting to happen</h3>

        @if ($scheduled->isEmpty())
            <p class="mt-4 rounded-xl border border-dashed border-sage/25 px-4 py-6 text-center text-sm text-sage">
                No scheduled sessions. Accept a booking request to create one.
            </p>
        @else
            <ul class="mt-4 divide-y divide-sage/10">
                @foreach ($scheduled as $session)
                    <li class="flex flex-wrap items-center justify-between gap-3 py-3">
                        <div>
                            <p class="font-display text-base font-bold uppercase tracking-wider text-cream">
                                {{ $session->student->name }} &middot; {{ $session->subject->course_code }}
                            </p>
                            <p class="text-sm text-sage">
                                {{ $session->starts_at->format('D, M j, Y') }},
                                {{ $session->starts_at->format('g:i A') }} – {{ $session->ends_at->format('g:i A') }}
                            </p>
                            @if ($session->session_link)
                                <p class="text-xs text-sage">Link: <span class="text-mint">{{ $session->session_link }}</span></p>
                            @endif
                            @if ($session->meetup_location)
                                <p class="text-xs text-sage">Meetup: <span class="text-mint">{{ $session->meetup_location }}</span></p>
                            @endif
                        </div>

                        <div class="flex flex-wrap items-center gap-3">
                            <a href="{{ route('chats.show', $session->booking_request_id) }}"
                               class="font-display text-xs font-bold uppercase tracking-[0.2em] text-accent hover:text-accent/80">
                                Message &rarr;
                            </a>

                            <form method="POST" action="{{ route('tutor.sessions.complete', $session) }}"
                                    onsubmit="return confirm('Mark this session as completed?');">
                                @csrf

                                <button type="submit" class="rounded-lg bg-accent px-4 py-2 font-display text-xs font-bold uppercase tracking-[0.15em] text-ink transition hover:bg-accent/90">
                                    Mark completed
                                </button>
                            </form>
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

    <div class="card mt-6">
        <p class="eyebrow">Completed</p>
        <h3 class="mt-2 font-display text-2xl font-bold uppercase tracking-wide text-cream">Finished sessions</h3>

        @if ($completed->isEmpty())
            <p class="mt-4 rounded-xl border border-dashed border-sage/25 px-4 py-6 text-center text-sm text-sage">
                Nothing completed yet. Mark a scheduled session as completed once it has happened.
            </p>
        @else
            <ul class="mt-4 divide-y divide-sage/10">
                @foreach ($completed as $session)
                    <li class="flex flex-wrap items-center justify-between gap-3 py-3">
                        <div>
                            <p class="font-display text-base font-bold uppercase tracking-wider text-cream">
                                {{ $session->student->name }} &middot; {{ $session->subject->course_code }}
                            </p>
                            <p class="text-sm text-sage">
                                {{ $session->starts_at->format('D, M j, Y') }}
                                @if ($session->completed_at)
                                    &middot; completed {{ $session->completed_at->format('M j') }}
                                @endif
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center gap-4">
                            @if ($session->badge)
                                <span class="rounded-full border border-accent/40 bg-accent/10 px-3 py-1 font-display text-[0.65rem] font-bold uppercase tracking-[0.15em] text-accent">
                                    &#9733; Badge {{ $session->badge->reference }}
                                </span>
                            @endif

                            <a href="{{ route('chats.show', $session->booking_request_id) }}"
                               class="font-display text-xs font-bold uppercase tracking-[0.2em] text-accent hover:text-accent/80">
                                Message &rarr;
                            </a>

                            @if ($session->rating)
                                <div class="text-right">
                                    <p class="font-display text-sm font-bold text-accent">&#9733; {{ $session->rating->score }}/5</p>
                                    @if ($session->rating->comment)
                                        <p class="max-w-xs text-xs italic text-sage">&ldquo;{{ $session->rating->comment }}&rdquo;</p>
                                    @endif
                                </div>
                            @else
                                <span class="text-xs uppercase tracking-[0.2em] text-sage">Not rated yet</span>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</x-app-layout>
