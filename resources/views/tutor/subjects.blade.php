<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="eyebrow">Tutor tools</p>
                <h2 class="mt-1 font-display text-3xl font-bold uppercase tracking-wide text-cream">Your subjects</h2>
            </div>

            <a href="{{ route('tutor.dashboard') }}" class="font-display text-xs font-bold uppercase tracking-[0.2em] text-accent hover:text-accent/80">
                Tutor home
            </a>
        </div>
    </x-slot>

    <div class="grid gap-6 lg:grid-cols-5">
        <div class="card lg:col-span-3">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <p class="eyebrow">Listed</p>
                    <h3 class="mt-2 font-display text-2xl font-bold uppercase tracking-wide text-cream">
                        {{ $current->count() }} {{ Str::plural('subject', $current->count()) }}
                    </h3>
                </div>
            </div>

            @if ($current->isEmpty())
                <p class="mt-4 rounded-xl border border-dashed border-sage/25 px-4 py-6 text-center text-sm text-sage">
                    You have not listed any subject yet. Students can only find you through the subjects you teach.
                </p>
            @else
                <ul class="mt-4 divide-y divide-sage/10">
                    @foreach ($current as $subject)
                        <li class="flex flex-wrap items-center justify-between gap-3 py-3">
                            <div>
                                <p class="font-display text-base font-bold uppercase tracking-wider text-cream">{{ $subject->course_code }}</p>
                                <p class="text-sm text-sage">{{ $subject->name }}</p>
                            </div>

                            <form method="POST" action="{{ route('tutor.subjects.destroy', $subject) }}"
                                    onsubmit="return confirm('Remove {{ $subject->course_code }} from your subjects?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-lg border border-red-400/30 px-3 py-1.5 font-display text-xs font-bold uppercase tracking-[0.15em] text-red-300 transition hover:border-red-400/60 hover:text-red-200">
                                    Remove
                                </button>
                            </form>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div class="card lg:col-span-2">
            <p class="eyebrow">Add a subject</p>
            <h3 class="mt-2 font-display text-2xl font-bold uppercase tracking-wide text-cream">Teach something new</h3>

            @if ($available->isEmpty())
                <p class="mt-4 text-sm text-sage">
                    You already teach every active subject. New subjects appear here once an adviser adds them.
                </p>
            @else
                <form method="POST" action="{{ route('tutor.subjects.store') }}" class="mt-4">
                    @csrf

                    <x-input-label for="subject_id" :value="__('Subject')" />
                    <select id="subject_id" name="subject_id"
                            class="mt-1 block w-full rounded-lg border-sage/25 bg-ink/50 py-2 text-sm text-cream focus:border-accent focus:ring-accent">
                        <option value="">Choose a subject…</option>
                        @foreach ($available as $subject)
                            <option value="{{ $subject->id }}" @selected(old('subject_id') == $subject->id)>
                                {{ $subject->course_code }} — {{ $subject->name }}
                            </option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('subject_id')" class="mt-2" />

                    <div class="mt-4">
                        <x-primary-button>{{ __('Add subject') }}</x-primary-button>
                    </div>
                </form>
            @endif
        </div>
    </div>
</x-app-layout>
