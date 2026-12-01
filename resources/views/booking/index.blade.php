<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="eyebrow">Student dashboard</p>
                <h2 class="mt-1 font-display text-3xl font-bold uppercase tracking-wide text-cream">My bookings</h2>
            </div>

            <a href="{{ route('search.index') }}" class="font-display text-xs font-bold uppercase tracking-[0.2em] text-accent hover:text-accent/80">
                Find a tutor &rarr;
            </a>
        </div>
    </x-slot>

    @if ($bookings->isEmpty())
        <div class="card text-center">
            <p class="eyebrow">Nothing booked yet</p>
            <h3 class="mt-2 font-display text-2xl font-bold uppercase tracking-wide text-cream">No booking requests</h3>
            <p class="mt-2 text-sm text-sage">Search for a subject, open a tutor's profile and request one of their open slots.</p>
            <a href="{{ route('search.index') }}" class="mt-4 inline-block font-display text-xs font-bold uppercase tracking-[0.2em] text-accent hover:text-accent/80">
                Start a search &rarr;
            </a>
        </div>
    @else
        <div class="space-y-4">
            @foreach ($bookings as $booking)
                <div class="card">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <p class="font-display text-xs font-bold uppercase tracking-[0.25em] text-sage">
                                {{ $booking->subject->course_code }}
                            </p>
                            <h3 class="mt-1 font-display text-2xl font-bold uppercase tracking-wide text-cream">
                                {{ $booking->subject->name }}
                            </h3>
                            <p class="mt-1 text-sm text-mint">
                                with {{ $booking->tutor->name }}
                                &middot;
                                {{ $booking->availabilitySlot->starts_at->format('D, M j, Y') }}
                                &middot;
                                {{ $booking->availabilitySlot->starts_at->format('g:i A') }} – {{ $booking->availabilitySlot->ends_at->format('g:i A') }}
                            </p>
                        </div>

                        @php
                            $badge = match ($booking->status) {
                                'pending' => 'border-sage/30 text-sage',
                                'accepted' => 'border-accent/50 bg-accent/10 text-accent',
                                'declined' => 'border-red-400/40 bg-red-500/10 text-red-300',
                                default => 'border-sage/30 text-sage',
                            };
                        @endphp

                        <span class="rounded-full border px-3 py-1 font-display text-xs font-bold uppercase tracking-[0.2em] {{ $badge }}">
                            {{ $booking->status }}
                        </span>
                    </div>

                    @if ($booking->note)
                        <p class="mt-3 border-l-2 border-sage/20 pl-3 text-sm italic text-sage">{{ $booking->note }}</p>
                    @endif

                    @if ($booking->status === 'accepted' && $booking->session)
                        <div class="mt-4 rounded-xl border border-accent/25 bg-accent/5 p-4">
                            <p class="eyebrow">Session confirmed</p>

                            <div class="mt-2 space-y-1 text-sm">
                                <p class="text-mint">
                                    {{ $booking->session->starts_at->format('l, F j, Y') }},
                                    {{ $booking->session->starts_at->format('g:i A') }} – {{ $booking->session->ends_at->format('g:i A') }}
                                </p>

                                @if ($booking->session->session_link)
                                    <p class="text-sage">
                                        Online session:
                                        <a href="{{ $booking->session->session_link }}" target="_blank" rel="noopener noreferrer"
                                            class="text-accent underline underline-offset-4">{{ $booking->session->session_link }}</a>
                                    </p>
                                @endif

                                @if ($booking->session->meetup_location)
                                    <p class="text-sage">Meetup location: <span class="text-cream">{{ $booking->session->meetup_location }}</span></p>
                                @endif
                            </div>
                        </div>
                    @elseif ($booking->status === 'pending')
                        <p class="mt-3 text-xs uppercase tracking-[0.2em] text-sage">Waiting for the tutor to respond</p>
                    @elseif ($booking->status === 'declined')
                        <p class="mt-3 text-xs uppercase tracking-[0.2em] text-sage">Declined — pick another slot or tutor</p>
                    @endif
                </div>
            @endforeach
        </div>
    @endif
</x-app-layout>
