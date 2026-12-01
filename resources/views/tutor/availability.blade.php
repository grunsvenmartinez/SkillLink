<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="eyebrow">Tutor tools</p>
                <h2 class="mt-1 font-display text-3xl font-bold uppercase tracking-wide text-cream">Availability</h2>
            </div>

            <a href="{{ route('tutor.dashboard') }}" class="font-display text-xs font-bold uppercase tracking-[0.2em] text-accent hover:text-accent/80">
                Tutor home
            </a>
        </div>
    </x-slot>

    @if ($errors->has('slot'))
        <div class="mb-6 rounded-xl border border-red-400/30 bg-red-500/10 px-4 py-3 text-sm text-red-200">
            {{ $errors->first('slot') }}
        </div>
    @endif

    <div class="grid gap-6 lg:grid-cols-5">
        <div class="space-y-6 lg:col-span-3">
            <div class="card">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <p class="eyebrow">Upcoming</p>
                        <h3 class="mt-2 font-display text-2xl font-bold uppercase tracking-wide text-cream">
                            {{ $upcoming->count() }} {{ Str::plural('slot', $upcoming->count()) }}
                        </h3>
                    </div>

                    <span class="rounded-full border border-sage/20 px-3 py-1 text-xs uppercase tracking-[0.2em] text-sage">
                        {{ $upcoming->where('is_booked', false)->count() }} open
                    </span>
                </div>

                @if ($upcoming->isEmpty())
                    <p class="mt-4 rounded-xl border border-dashed border-sage/25 px-4 py-6 text-center text-sm text-sage">
                        No upcoming slots. Open one so students can request a session with you.
                    </p>
                @else
                    <div class="mt-4 space-y-5">
                        @foreach ($groupedUpcoming as $day => $daySlots)
                            <div>
                                <p class="font-display text-xs font-bold uppercase tracking-[0.25em] text-sage">{{ $day }}</p>

                                <ul class="mt-2 divide-y divide-sage/10">
                                    @foreach ($daySlots as $slot)
                                        <li class="flex flex-wrap items-center justify-between gap-3 py-2.5">
                                            <div class="flex items-center gap-3">
                                                <span class="font-display text-base font-bold uppercase tracking-wider text-cream">
                                                    {{ $slot->starts_at->format('g:i A') }} – {{ $slot->ends_at->format('g:i A') }}
                                                </span>

                                                @if ($slot->is_booked)
                                                    <span class="rounded-full border border-accent/40 bg-accent/10 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-[0.2em] text-accent">Booked</span>
                                                @else
                                                    <span class="rounded-full border border-sage/25 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-[0.2em] text-sage">Open</span>
                                                @endif
                                            </div>

                                            @if ($slot->is_booked)
                                                <span class="text-xs text-sage">A student has booked this slot</span>
                                            @else
                                                <form method="POST" action="{{ route('tutor.availability.destroy', $slot) }}"
                                                        onsubmit="return confirm('Remove this slot?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="rounded-lg border border-red-400/30 px-3 py-1.5 font-display text-xs font-bold uppercase tracking-[0.15em] text-red-300 transition hover:border-red-400/60 hover:text-red-200">
                                                        Remove
                                                    </button>
                                                </form>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            @if ($past->isNotEmpty())
                <details class="card">
                    <summary class="cursor-pointer font-display text-sm font-bold uppercase tracking-[0.2em] text-sage marker:text-accent">
                        Past slots ({{ $past->count() }})
                    </summary>

                    <ul class="mt-4 divide-y divide-sage/10 text-sm">
                        @foreach ($past->take(10) as $slot)
                            <li class="flex items-center justify-between gap-3 py-2 text-sage">
                                <span>{{ $slot->starts_at->format('M j, Y · g:i A') }} – {{ $slot->ends_at->format('g:i A') }}</span>
                                <span class="text-xs uppercase tracking-wider">{{ $slot->is_booked ? 'Booked' : 'Open' }}</span>
                            </li>
                        @endforeach
                    </ul>
                </details>
            @endif
        </div>

        <div class="card h-fit lg:col-span-2">
            <p class="eyebrow">New slot</p>
            <h3 class="mt-2 font-display text-2xl font-bold uppercase tracking-wide text-cream">Open a time</h3>
            <p class="mt-2 text-sm leading-relaxed text-sage">
                Students can request any open slot. The slot is marked booked the moment you accept a request.
            </p>

            <form method="POST" action="{{ route('tutor.availability.store') }}" class="mt-5 space-y-4">
                @csrf

                <div>
                    <x-input-label for="date" :value="__('Date')" />
                    <x-text-input id="date" name="date" type="date" class="mt-1 block w-full"
                                    :value="old('date')" min="{{ now()->toDateString() }}" required />
                    <x-input-error :messages="$errors->get('date')" class="mt-2" />
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <x-input-label for="start_time" :value="__('Start')" />
                        <x-text-input id="start_time" name="start_time" type="time" class="mt-1 block w-full"
                                        :value="old('start_time', '10:00')" required />
                        <x-input-error :messages="$errors->get('start_time')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="end_time" :value="__('End')" />
                        <x-text-input id="end_time" name="end_time" type="time" class="mt-1 block w-full"
                                        :value="old('end_time', '11:00')" required />
                        <x-input-error :messages="$errors->get('end_time')" class="mt-2" />
                    </div>
                </div>

                <div class="pt-2">
                    <x-primary-button>{{ __('Open slot') }}</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
