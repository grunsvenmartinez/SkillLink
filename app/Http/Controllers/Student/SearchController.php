<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SearchController extends Controller
{
    /**
     * Student dashboard: search subjects by course code or name, then list the
     * tutors who teach the matching subjects with their ratings and open slots.
     */
    public function index(Request $request): View
    {
        $term = mb_substr(trim((string) $request->query('q', '')), 0, 60);

        // Escape LIKE wildcards so a literal % or _ does not match everything.
        $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\%', '\_'], $term);
        $pattern = '%'.$escaped.'%';

        $subjects = Subject::active()
            ->when($term !== '', function (Builder $query) use ($pattern) {
                $query->where(function (Builder $inner) use ($pattern) {
                    $inner->where('course_code', 'like', $pattern)
                        ->orWhere('name', 'like', $pattern);
                });
            })
            ->orderBy('course_code')
            ->get();

        $tutors = collect();

        if ($subjects->isNotEmpty()) {
            // INNER JOIN: only tutors who actually teach one of the matching subjects.
            $tutorIds = DB::table('tutor_subjects')
                ->join('subjects', 'subjects.id', '=', 'tutor_subjects.subject_id')
                ->join('users', 'users.id', '=', 'tutor_subjects.tutor_id')
                ->whereIn('subjects.id', $subjects->pluck('id'))
                ->where('subjects.is_active', true)
                ->where('users.role', User::ROLE_TUTOR)
                ->where('users.is_active', true)
                ->distinct()
                ->pluck('users.id');

            $tutors = User::query()
                ->whereIn('id', $tutorIds)
                ->with(['subjects' => fn ($query) => $query->orderBy('course_code')])
                ->withAvg('ratingsReceived as average_rating', 'score')
                ->withCount('ratingsReceived as ratings_count')
                ->withCount(['availabilitySlots as open_slots_count' => function (Builder $query) {
                    $query->where('is_booked', false)->where('starts_at', '>', now());
                }])
                ->get()
                ->sortBy([
                    ['average_rating', 'desc'],
                    ['ratings_count', 'desc'],
                    ['name', 'asc'],
                ])
                ->values();
        }

        return view('student.search', [
            'term' => $term,
            'subjects' => $subjects,
            'tutors' => $tutors,
            'matchedSubjectIds' => $subjects->pluck('id')->all(),
        ]);
    }

    /**
     * A tutor's public profile plus the slots a student could request.
     */
    public function showTutor(Request $request, User $tutor): View
    {
        abort_unless($tutor->isTutor() && $tutor->is_active, 404);

        $tutor->load(['subjects' => fn ($query) => $query->orderBy('course_code')]);

        $slots = $tutor->availabilitySlots()
            ->where('is_booked', false)
            ->where('starts_at', '>', now())
            ->orderBy('starts_at')
            ->get();

        return view('student.tutor', [
            'tutor' => $tutor,
            'slots' => $slots,
            'groupedSlots' => $slots->groupBy(fn ($slot) => $slot->starts_at->format('l, F j, Y')),
            // Average and count always come from a query over ratings, never a stored column.
            'averageRating' => $tutor->ratingsReceived()->avg('score'),
            'ratingCount' => $tutor->ratingsReceived()->count(),
            'reviews' => $tutor->ratingsReceived()->with('student')->latest()->limit(6)->get(),
        ]);
    }
}
