<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="eyebrow">Messages</p>
                <h2 class="mt-1 font-display text-3xl font-bold uppercase tracking-wide text-cream">Conversations</h2>
            </div>

            @if (Auth::user()->isStudent())
                <a href="{{ route('bookings.index') }}" class="font-display text-xs font-bold uppercase tracking-[0.2em] text-accent hover:text-accent/80">
                    My bookings &rarr;
                </a>
            @else
                <a href="{{ route('tutor.sessions.index') }}" class="font-display text-xs font-bold uppercase tracking-[0.2em] text-accent hover:text-accent/80">
                    My sessions &rarr;
                </a>
            @endif
        </div>
    </x-slot>

    @if ($chats->isEmpty())
        <div class="card text-center">
            <p class="eyebrow">No chats yet</p>
            <h3 class="mt-2 font-display text-2xl font-bold uppercase tracking-wide text-cream">Chats open after an accepted request</h3>
            <p class="mt-2 text-sm text-sage">
                When a tutor accepts a booking request, a conversation opens here so the student and tutor can agree on the details.
            </p>
        </div>
    @else
        <div class="space-y-4">
            @foreach ($chats as $chat)
                @php
                    $other = $chat->otherParty(Auth::user());
                    $last = $chat->messages->last();
                @endphp

                <a href="{{ route('chats.show', $chat) }}" class="card block transition duration-150 hover:border-accent/40">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <p class="font-display text-xs font-bold uppercase tracking-[0.25em] text-sage">
                                {{ $chat->subject->course_code }}
                            </p>
                            <h3 class="mt-1 font-display text-2xl font-bold uppercase tracking-wide text-cream">
                                {{ $other->name }}
                            </h3>
                            <p class="mt-1 text-sm text-mint">
                                {{ $chat->subject->name }}
                                &middot;
                                session {{ $chat->availabilitySlot->starts_at->format('D, M j, g:i A') }}
                            </p>
                        </div>

                        @if ($chat->unread_count > 0)
                            <span class="rounded-full border border-accent/50 bg-accent/10 px-3 py-1 font-display text-xs font-bold uppercase tracking-[0.2em] text-accent">
                                {{ $chat->unread_count }} new
                            </span>
                        @endif
                    </div>

                    <p class="mt-3 truncate border-l-2 border-sage/20 pl-3 text-sm text-sage">
                        @if ($last)
                            <span class="text-mint">{{ (int) $last->sender_id === Auth::id() ? 'You' : $last->sender->name }}:</span>
                            {{ \Illuminate\Support\Str::limit($last->body, 120) }}
                        @else
                            No messages yet — say hello.
                        @endif
                    </p>
                </a>
            @endforeach
        </div>
    @endif
</x-app-layout>
