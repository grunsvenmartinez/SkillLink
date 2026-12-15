<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="eyebrow">Adviser</p>
                <h2 class="mt-1 font-display text-3xl font-bold uppercase tracking-wide text-cream">Tutoring activity</h2>
            </div>

            <span class="rounded-full border border-accent/40 bg-accent/10 px-4 py-1 font-display text-xs font-bold uppercase tracking-[0.2em] text-accent">
                Live from the database
            </span>
        </div>
    </x-slot>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="card">
            <p class="eyebrow">Sessions</p>
            <p class="mt-2 font-display text-4xl font-bold text-cream" data-metric="sessions">{{ $totals['sessions'] }}</p>
            <p class="mt-1 text-xs text-sage">{{ $totals['completed'] }} completed · {{ $totals['scheduled'] }} scheduled</p>
        </div>

        <div class="card">
            <p class="eyebrow">Ratings</p>
            <p class="mt-2 font-display text-4xl font-bold text-cream" data-metric="ratings">{{ $totals['ratings'] }}</p>
            <p class="mt-1 text-xs text-sage">one per completed session, max</p>
        </div>

        <div class="card">
            <p class="eyebrow">Average rating</p>
            <p class="mt-2 font-display text-4xl font-bold text-accent" data-metric="average">{{ $totals['average'] !== null ? number_format($totals['average'], 2) : '—' }}</p>
            <p class="mt-1 text-xs text-sage">computed with AVG(score)</p>
        </div>

        <div class="card">
            <p class="eyebrow">Active tutors</p>
            <p class="mt-2 font-display text-4xl font-bold text-cream" data-metric="tutors">{{ $totals['tutors'] }}</p>
            <p class="mt-1 text-xs text-sage">{{ $totals['tutors_without_sessions'] }} with no sessions yet</p>
        </div>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <div class="card">
            <p class="eyebrow">Chart</p>
            <h3 class="mt-2 font-display text-2xl font-bold uppercase tracking-wide text-cream">Sessions per subject</h3>
            <p class="mt-1 text-sm text-sage">Every active subject is included, even at zero.</p>

            <div class="mt-4 h-72">
                <canvas id="subjectChart" aria-label="Sessions per subject chart" role="img"></canvas>
            </div>
        </div>

        <div class="card">
            <p class="eyebrow">Chart</p>
            <h3 class="mt-2 font-display text-2xl font-bold uppercase tracking-wide text-cream">Sessions per tutor</h3>
            <p class="mt-1 text-sm text-sage">Tutors with no sessions appear at zero.</p>

            <div class="mt-4 h-72">
                <canvas id="tutorChart" aria-label="Sessions per tutor chart" role="img"></canvas>
            </div>
        </div>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <div class="card">
            <p class="eyebrow">Per tutor</p>
            <h3 class="mt-2 font-display text-2xl font-bold uppercase tracking-wide text-cream">Sessions and ratings</h3>

            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-sage/20 text-xs uppercase tracking-[0.15em] text-sage">
                        <tr>
                            <th class="py-2 pe-3 font-medium">Tutor</th>
                            <th class="py-2 pe-3 text-right font-medium">Sessions</th>
                            <th class="py-2 pe-3 text-right font-medium">Ratings</th>
                            <th class="py-2 text-right font-medium">Average</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sage/10">
                        @foreach ($tutors as $tutor)
                            <tr>
                                <td class="py-2.5 pe-3">
                                    <p class="text-cream">{{ $tutor->name }}</p>
                                    <p class="text-xs text-sage">{{ $tutor->headline ?: 'Peer tutor' }}</p>
                                </td>
                                <td class="py-2.5 pe-3 text-right text-mint" data-tutor-sessions="{{ $tutor->id }}">{{ $tutor->sessions_count }}</td>
                                <td class="py-2.5 pe-3 text-right text-sage">{{ $tutor->ratings_count }}</td>
                                <td class="py-2.5 text-right" data-tutor-average="{{ $tutor->id }}">@if ($tutor->average_rating !== null)<span class="font-display font-bold text-accent">&#9733; {{ number_format($tutor->average_rating, 2) }}</span>@else<span class="text-sage">&mdash;</span>@endif</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <p class="mt-3 text-xs text-sage">
                {{ $totals['tutors_without_sessions'] }} tutor(s) have no sessions yet and still appear here thanks to the LEFT JOIN.
            </p>
        </div>

        <div class="card">
            <p class="eyebrow">Per subject</p>
            <h3 class="mt-2 font-display text-2xl font-bold uppercase tracking-wide text-cream">Sessions by course</h3>

            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-sage/20 text-xs uppercase tracking-[0.15em] text-sage">
                        <tr>
                            <th class="py-2 pe-3 font-medium">Course</th>
                            <th class="py-2 pe-3 font-medium">Subject</th>
                            <th class="py-2 text-right font-medium">Sessions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sage/10">
                        @foreach ($subjects as $subject)
                            <tr>
                                <td class="py-2.5 pe-3 font-display font-bold uppercase tracking-wider text-cream">{{ $subject->course_code }}</td>
                                <td class="py-2.5 pe-3 text-sage">{{ $subject->name }}</td>
                                <td class="py-2.5 text-right text-mint" data-subject-sessions="{{ $subject->id }}">{{ $subject->sessions_count }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        const accent = '#F5C518';
        const mint = '#CFE3C8';
        const sage = '#AFC2B6';
        const grid = 'rgba(175, 194, 182, 0.12)';

        // Chart.js changes the options object in place, so every chart needs its
        // own fresh object. A shared object breaks the scales of the second chart.
        const makeOptions = (indexAxis = 'x') => ({
            responsive: true,
            maintainAspectRatio: false,
            indexAxis,
            plugins: {
                legend: { display: false },
                tooltip: { backgroundColor: '#10281F', borderColor: accent, borderWidth: 1 },
            },
            scales: {
                x: {
                    ticks: { color: sage, font: { family: 'Barlow', size: 12 } },
                    grid: { color: grid },
                },
                y: {
                    beginAtZero: true,
                    ticks: { color: sage, precision: 0, font: { family: 'Barlow', size: 12 } },
                    grid: { color: grid },
                },
            },
        });

        new Chart(document.getElementById('subjectChart'), {
            type: 'bar',
            data: {
                labels: @json($subjectChart['labels']),
                datasets: [{
                    label: 'Sessions',
                    data: @json($subjectChart['values']),
                    backgroundColor: accent,
                    borderRadius: 6,
                    maxBarThickness: 48,
                }],
            },
            options: makeOptions(),
        });

        new Chart(document.getElementById('tutorChart'), {
            type: 'bar',
            data: {
                labels: @json($tutorChart['labels']),
                datasets: [{
                    label: 'Sessions',
                    data: @json($tutorChart['values']),
                    backgroundColor: mint,
                    borderRadius: 6,
                    maxBarThickness: 28,
                }],
            },
            options: makeOptions('y'),
        });
    </script>
</x-app-layout>
