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

    @if ($reviews->isNotEmpty())
        <div class="card mt-6">
            <p class="eyebrow">Recent reviews</p>

            <ul class="mt-3 grid gap-4 sm:grid-cols-2">
                @foreach ($reviews as $review)
                    <li class="rounded-xl border border-sage/15 bg-ink/30 p-4">
                        <div class="flex items-center justify-between gap-3">
                            <p class="text-sm text-cream">{{ $review->student->name }}</p>
                            <p class="font-display text-sm font-bold text-accent">&#9733; {{ $review->score }}/5</p>
                        </div>

                        @if ($review->comment)
                            <p class="mt-2 text-sm italic text-sage">&ldquo;{{ $review->comment }}&rdquo;</p>
                        @endif

                        <p class="mt-2 text-[11px] uppercase tracking-wider text-sage/70">{{ $review->created_at->format('M j, Y') }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($slots->isNotEmpty() && $tutor->subjects->isNotEmpty())
        <div class="card mt-6">
            <p class="eyebrow">Booking request</p>
            <h3 class="mt-2 font-display text-2xl font-bold uppercase tracking-wide text-cream">Request a session</h3>
            <p class="mt-2 text-sm text-sage">
                Pick the subject and one of {{ $tutor->name }}'s open slots. The tutor accepts or declines,
                and the confirmed session appears on your bookings page.
            </p>

            <form method="POST" action="{{ route('bookings.store') }}" class="mt-5 grid gap-4 md:grid-cols-2">
                @csrf
                <input type="hidden" name="tutor_id" value="{{ $tutor->id }}">

                <div>
                    <x-input-label for="subject_id" :value="__('Subject')" />
                    <select id="subject_id" name="subject_id"
                            class="mt-1 block w-full rounded-lg border-sage/25 bg-ink/50 py-2 text-sm text-cream focus:border-accent focus:ring-accent">
                        @foreach ($tutor->subjects as $subject)
                            <option value="{{ $subject->id }}" @selected(old('subject_id') == $subject->id)>
                                {{ $subject->course_code }} — {{ $subject->name }}
                            </option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('subject_id')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="availability_slot_id" :value="__('Slot')" />
                    <select id="availability_slot_id" name="availability_slot_id"
                            class="mt-1 block w-full rounded-lg border-sage/25 bg-ink/50 py-2 text-sm text-cream focus:border-accent focus:ring-accent">
                        @foreach ($groupedSlots as $day => $daySlots)
                            <optgroup label="{{ $day }}">
                                @foreach ($daySlots as $slot)
                                    <option value="{{ $slot->id }}" @selected(old('availability_slot_id') == $slot->id)>
                                        {{ $slot->starts_at->format('g:i A') }} – {{ $slot->ends_at->format('g:i A') }}
                                    </option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('availability_slot_id')" class="mt-2" />
                </div>

                <div class="md:col-span-2">
                    <x-input-label for="note" :value="__('What do you need help with? (optional)')" />
                    <textarea id="note" name="note" rows="3" maxlength="500"
                                class="mt-1 block w-full rounded-lg border-sage/25 bg-ink/50 text-cream placeholder-sage/50 shadow-sm focus:border-accent focus:ring-accent"
                                placeholder="Chapter 4 joins and normalization, please.">{{ old('note') }}</textarea>
                    <x-input-error :messages="$errors->get('note')" class="mt-2" />
                </div>

                <div class="md:col-span-2">
                    <x-primary-button>{{ __('Send booking request') }}</x-primary-button>
                </div>
            </form>
        </div>
    @endif
</x-app-layout>
