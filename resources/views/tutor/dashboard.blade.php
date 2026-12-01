<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="eyebrow">Tutor tools</p>
            <h2 class="mt-1 font-display text-3xl font-bold uppercase tracking-wide text-cream">Tutoring setup</h2>
        </div>
    </x-slot>

    <div class="grid gap-6 md:grid-cols-2">
        <div class="card">
            <h3 class="font-display text-2xl font-bold uppercase tracking-wide text-cream">Profile &amp; subjects</h3>
            <p class="mt-2 text-sm leading-relaxed text-sage">
                Describe what you tutor, add the course codes you can help with, and keep your introduction current.
            </p>
        </div>

        <div class="card">
            <h3 class="font-display text-2xl font-bold uppercase tracking-wide text-cream">Availability</h3>
            <p class="mt-2 text-sm leading-relaxed text-sage">
                Open weekly time slots so students can request a session that already fits your schedule.
            </p>
        </div>
    </div>
</x-app-layout>
