<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="eyebrow">Dashboard</p>
                <h2 class="mt-1 font-display text-3xl font-bold uppercase tracking-wide text-cream">
                    {{ Auth::user()->name }}
                </h2>
            </div>

            <span class="rounded-full border border-accent/40 bg-accent/10 px-4 py-1 font-display text-xs font-bold uppercase tracking-[0.2em] text-accent">
                {{ Auth::user()->role }}
            </span>
        </div>
    </x-slot>

    <div class="grid gap-6 md:grid-cols-2">
        @if (Auth::user()->isStudent())
            <div class="card">
                <p class="eyebrow">Find help</p>
                <h3 class="mt-2 font-display text-2xl font-bold uppercase tracking-wide text-cream">Course search</h3>
                <p class="mt-2 text-sm leading-relaxed text-sage">
                    Search by course code or subject name to see peer tutors, their ratings and their available schedules.
                </p>
                <p class="mt-4 inline-block rounded-lg border border-sage/20 px-3 py-1 text-xs uppercase tracking-[0.2em] text-sage">
                    Arriving in the next modules
                </p>
            </div>
        @endif

        @if (Auth::user()->isTutor())
            <a href="{{ route('tutor.dashboard') }}" class="card block transition duration-150 hover:border-accent/40">
                <p class="eyebrow">Tutor tools</p>
                <h3 class="mt-2 font-display text-2xl font-bold uppercase tracking-wide text-cream">Your tutoring setup</h3>
                <p class="mt-2 text-sm leading-relaxed text-sage">
                    Publish a tutor profile, list the subjects you can teach and open availability slots for booking.
                </p>
                <p class="mt-4 font-display text-sm font-bold uppercase tracking-[0.2em] text-accent">Open tutor tools &rarr;</p>
            </a>
        @endif

        @if (Auth::user()->isAdviser())
            <a href="{{ route('adviser.dashboard') }}" class="card block transition duration-150 hover:border-accent/40">
                <p class="eyebrow">Adviser</p>
                <h3 class="mt-2 font-display text-2xl font-bold uppercase tracking-wide text-cream">Activity report</h3>
                <p class="mt-2 text-sm leading-relaxed text-sage">
                    Review tutoring activity across subjects and tutors, including average session ratings.
                </p>
                <p class="mt-4 font-display text-sm font-bold uppercase tracking-[0.2em] text-accent">Open report &rarr;</p>
            </a>
        @endif

        <div class="card">
            <p class="eyebrow">Account</p>
            <dl class="mt-3 space-y-2 text-sm">
                <div class="flex justify-between gap-4 border-b border-sage/10 pb-2">
                    <dt class="text-sage">Name</dt>
                    <dd class="text-mint">{{ Auth::user()->name }}</dd>
                </div>
                <div class="flex justify-between gap-4 border-b border-sage/10 pb-2">
                    <dt class="text-sage">Email</dt>
                    <dd class="truncate text-mint">{{ Auth::user()->email }}</dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-sage">Role</dt>
                    <dd class="uppercase tracking-wider text-mint">{{ Auth::user()->role }}</dd>
                </div>
            </dl>

            <a href="{{ route('profile.edit') }}" class="mt-4 inline-block font-display text-sm font-bold uppercase tracking-[0.2em] text-accent hover:text-accent/80">
                Edit profile &rarr;
            </a>
        </div>
    </div>
</x-app-layout>
