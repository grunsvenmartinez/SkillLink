<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="eyebrow">{{ $booking->subject->course_code }} &middot; with {{ $other->name }}</p>
                <h2 class="mt-1 font-display text-3xl font-bold uppercase tracking-wide text-cream">
                    {{ $booking->subject->name }}
                </h2>
                <p class="mt-1 text-sm text-mint">
                    Session {{ $booking->availabilitySlot->starts_at->format('D, M j, Y') }},
                    {{ $booking->availabilitySlot->starts_at->format('g:i A') }} – {{ $booking->availabilitySlot->ends_at->format('g:i A') }}
                </p>
            </div>

            <a href="{{ route('chats.index') }}" class="font-display text-xs font-bold uppercase tracking-[0.2em] text-accent hover:text-accent/80">
                All conversations &rarr;
            </a>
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
        @if ($messages->isEmpty())
            <p class="rounded-xl border border-dashed border-sage/25 px-4 py-8 text-center text-sm text-sage">
                No messages yet. Say hello to {{ $other->name }}.
            </p>
        @else
            <ul class="space-y-3">
                @foreach ($messages as $message)
                    @php
                        $mine = (int) $message->sender_id === Auth::id();
                    @endphp

                    <li class="flex {{ $mine ? 'justify-end' : 'justify-start' }}">
                        <div class="max-w-[85%] rounded-2xl border px-4 py-3 {{ $mine ? 'border-accent/30 bg-accent/15' : 'border-sage/20 bg-ink/60' }}">
                            <p class="font-display text-[0.65rem] font-bold uppercase tracking-[0.2em] {{ $mine ? 'text-accent' : 'text-sage' }}">
                                {{ $mine ? 'You' : $message->sender->name }}
                                &middot;
                                {{ $message->created_at->format('M j, g:i A') }}
                            </p>
                            <p class="mt-1 whitespace-pre-line break-words text-sm text-cream">{{ $message->body }}</p>
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif

        <form method="POST" action="{{ route('chats.store', $booking) }}" class="mt-6 border-t border-sage/10 pt-4">
            @csrf

            <x-input-label for="body" :value="__('Message')" />

            <textarea id="body" name="body" rows="3" maxlength="1000" required
                      class="mt-1 block w-full rounded-lg border-sage/25 bg-ink/50 text-cream placeholder-sage/50 shadow-sm focus:border-accent focus:ring-accent"
                      placeholder="Write a message to {{ $other->name }}...">{{ old('body') }}</textarea>

            <x-input-error :messages="$errors->get('body')" class="mt-2" />

            <div class="mt-3 flex flex-wrap items-center justify-between gap-3">
                <p class="text-xs uppercase tracking-[0.2em] text-sage">Up to 1000 characters</p>
                <x-primary-button>{{ __('Send') }}</x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>
