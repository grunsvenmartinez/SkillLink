<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="eyebrow">Tutor tools</p>
                <h2 class="mt-1 font-display text-3xl font-bold uppercase tracking-wide text-cream">Tutoring setup</h2>
            </div>

            <span class="rounded-full border border-accent/40 bg-accent/10 px-4 py-1 font-display text-xs font-bold uppercase tracking-[0.2em] text-accent">
                {{ $tutor->subjects->count() }} {{ Str::plural('subject', $tutor->subjects->count()) }}
            </span>
        </div>
    </x-slot>

    @if (blank($tutor->headline) || blank($tutor->bio))
        <div class="mb-6 rounded-xl border border-accent/30 bg-accent/10 px-4 py-3 text-sm text-cream">
            Your profile is still incomplete. Add a headline and a short bio so students know what you tutor —
            <a href="{{ route('tutor.profile.edit') }}" class="font-semibold text-accent underline underline-offset-4">finish your profile</a>.
        </div>
    @endif

    <div class="grid gap-6 md:grid-cols-2">
        <div class="card">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="eyebrow">Profile</p>
                    <h3 class="mt-2 font-display text-2xl font-bold uppercase tracking-wide text-cream">{{ $tutor->name }}</h3>
                    <p class="mt-1 text-sm text-mint">{{ $tutor->headline ?: 'No headline yet' }}</p>
                </div>

                <a href="{{ route('tutor.profile.edit') }}" class="shrink-0 font-display text-xs font-bold uppercase tracking-[0.2em] text-accent hover:text-accent/80">
                    Edit
                </a>
            </div>

            <p class="mt-4 text-sm leading-relaxed text-sage">
                {{ $tutor->bio ?: 'Students see this space for your introduction and teaching style.' }}
            </p>
        </div>

        <div class="card">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="eyebrow">Subjects</p>
                    <h3 class="mt-2 font-display text-2xl font-bold uppercase tracking-wide text-cream">What you teach</h3>
                </div>

                <a href="{{ route('tutor.subjects.index') }}" class="shrink-0 font-display text-xs font-bold uppercase tracking-[0.2em] text-accent hover:text-accent/80">
                    Manage
                </a>
            </div>

            @if ($tutor->subjects->isEmpty())
                <p class="mt-4 text-sm text-sage">
                    No subjects listed yet. Add the course codes you can tutor so students can find you.
                </p>
            @else
                <ul class="mt-4 flex flex-wrap gap-2">
                    @foreach ($tutor->subjects as $subject)
                        <li class="rounded-lg border border-sage/20 bg-ink/40 px-3 py-1.5 text-xs uppercase tracking-wider text-mint">
                            {{ $subject->course_code }}
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div class="card">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="eyebrow">Rating</p>

                    @if ($ratingCount > 0)
                        <h3 class="mt-2 font-display text-2xl font-bold text-accent">&#9733; {{ number_format($averageRating, 1) }}</h3>
                        <p class="mt-2 text-sm text-sage">from {{ $ratingCount }} {{ Str::plural('review', $ratingCount) }}</p>
                    @else
                        <h3 class="mt-2 font-display text-2xl font-bold uppercase tracking-wide text-cream">No ratings yet</h3>
                        <p class="mt-2 text-sm text-sage">Students rate a session once you mark it completed.</p>
                    @endif
                </div>

                <a href="{{ route('tutor.sessions.index') }}" class="shrink-0 font-display text-xs font-bold uppercase tracking-[0.2em] text-accent hover:text-accent/80">
                    Sessions
                </a>
            </div>
        </div>

        <div class="card">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="eyebrow">Requests</p>
                    <h3 class="mt-2 font-display text-2xl font-bold uppercase tracking-wide text-cream">
                        {{ $pendingRequests }} pending
                    </h3>
                    <p class="mt-2 text-sm text-sage">Students waiting for your answer on a slot.</p>
                </div>

                <a href="{{ route('tutor.requests.index') }}" class="shrink-0 font-display text-xs font-bold uppercase tracking-[0.2em] text-accent hover:text-accent/80">
                    Open
                </a>
            </div>
        </div>

        <div class="card md:col-span-2">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <p class="eyebrow">Availability</p>
                    <h3 class="mt-2 font-display text-2xl font-bold uppercase tracking-wide text-cream">
                        {{ $openSlots }} open {{ Str::plural('slot', $openSlots) }}
                    </h3>
                    <p class="mt-2 text-sm text-sage">
                        Open the times you can teach. A slot is marked booked as soon as you accept a request for it.
                    </p>
                </div>

                <a href="{{ route('tutor.availability.index') }}" class="font-display text-xs font-bold uppercase tracking-[0.2em] text-accent hover:text-accent/80">
                    Manage availability &rarr;
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
