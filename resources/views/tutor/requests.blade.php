<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="eyebrow">Tutor tools</p>
                <h2 class="mt-1 font-display text-3xl font-bold uppercase tracking-wide text-cream">Booking requests</h2>
            </div>

            <span class="rounded-full border border-accent/40 bg-accent/10 px-4 py-1 font-display text-xs font-bold uppercase tracking-[0.2em] text-accent">
                {{ $pending->count() }} pending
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

    @if ($pending->isEmpty())
        <div class="card text-center">
            <p class="eyebrow">All clear</p>
            <h3 class="mt-2 font-display text-2xl font-bold uppercase tracking-wide text-cream">No pending requests</h3>
            <p class="mt-2 text-sm text-sage">When a student requests one of your open slots it will appear here.</p>
        </div>
    @else
        <div class="space-y-4">
            @foreach ($pending as $booking)
                <div class="card">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <p class="font-display text-xs font-bold uppercase tracking-[0.25em] text-sage">{{ $booking->subject->course_code }}</p>
                            <h3 class="mt-1 font-display text-2xl font-bold uppercase tracking-wide text-cream">
                                {{ $booking->student->name }}
                            </h3>
                            <p class="mt-1 text-sm text-mint">
                                {{ $booking->subject->name }}
                                &middot;
                                {{ $booking->availabilitySlot->starts_at->format('D, M j, Y') }}
                                &middot;
                                {{ $booking->availabilitySlot->starts_at->format('g:i A') }} – {{ $booking->availabilitySlot->ends_at->format('g:i A') }}
                            </p>
                            <p class="mt-1 text-xs text-sage">{{ $booking->student->email }}</p>
                        </div>

                        <span class="rounded-full border border-sage/30 px-3 py-1 font-display text-xs font-bold uppercase tracking-[0.2em] text-sage">
                            Pending
                        </span>
                    </div>

                    @if ($booking->note)
                        <p class="mt-3 border-l-2 border-sage/20 pl-3 text-sm italic text-sage">{{ $booking->note }}</p>
                    @endif

                    <div class="mt-5 grid gap-4 border-t border-sage/10 pt-4 lg:grid-cols-2">
                        <form method="POST" action="{{ route('tutor.requests.accept', $booking) }}" class="grid gap-3 sm:grid-cols-2">
                            @csrf

                            <div>
                                <x-input-label for="session_link_{{ $booking->id }}" :value="__('Session link (online)')" />
                                <x-text-input id="session_link_{{ $booking->id }}" name="session_link" type="url"
                                                class="mt-1 block w-full" placeholder="https://meet.google.com/..." />
                            </div>

                            <div>
                                <x-input-label for="meetup_location_{{ $booking->id }}" :value="__('Or campus meetup')" />
                                <x-text-input id="meetup_location_{{ $booking->id }}" name="meetup_location" type="text"
                                                class="mt-1 block w-full" placeholder="Library, 2nd floor" />
                            </div>

                            <p class="text-xs text-sage sm:col-span-2">Fill in at least one: a link for an online session or a meetup location on campus.</p>

                            <div class="sm:col-span-2">
                                <x-primary-button>{{ __('Accept request') }}</x-primary-button>
                            </div>
                        </form>

                        <form method="POST" action="{{ route('tutor.requests.decline', $booking) }}"
                                onsubmit="return confirm('Decline this request?');" class="flex items-start justify-end">
                            @csrf
                            <button type="submit" class="rounded-lg border border-red-400/30 px-4 py-2.5 font-display text-sm font-bold uppercase tracking-[0.15em] text-red-300 transition hover:border-red-400/60 hover:text-red-200">
                                Decline
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    @if ($history->isNotEmpty())
        <div class="card mt-6">
            <p class="eyebrow">Recent answers</p>

            <ul class="mt-3 divide-y divide-sage/10 text-sm">
                @foreach ($history as $booking)
                    <li class="flex flex-wrap items-center justify-between gap-2 py-2.5">
                        <div>
                            <span class="text-cream">{{ $booking->student->name }}</span>
                            <span class="text-sage">· {{ $booking->subject->course_code }} · {{ $booking->availabilitySlot->starts_at->format('M j, g:i A') }}</span>
                        </div>

                        <div class="flex items-center gap-4">
                            <span class="text-xs uppercase tracking-wider {{ $booking->status === 'accepted' ? 'text-accent' : 'text-sage' }}">
                                {{ $booking->status }}
                            </span>

                            @if ($booking->status === 'accepted')
                                <a href="{{ route('chats.show', $booking) }}" class="font-display text-xs font-bold uppercase tracking-[0.2em] text-accent hover:text-accent/80">
                                    Message &rarr;
                                </a>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif
</x-app-layout>
