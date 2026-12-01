<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdviserReportController extends Controller
{
    /**
     * Tutoring activity report.
     *
     * Both breakdowns start from the dimension table (subjects / tutors) and
     * LEFT JOIN the fact table (sessions), so a subject with no sessions and a
     * tutor with no sessions still appear with a count of zero.
     *
     * Ratings are aggregated in a separate LEFT JOIN so that joining sessions
     * and ratings together cannot multiply the rating rows and skew the average.
     */
    public function __invoke(Request $request): View
    {
        $subjects = DB::table('subjects')
            ->leftJoin('sessions', 'sessions.subject_id', '=', 'subjects.id')
            ->where('subjects.is_active', true)
            ->groupBy('subjects.id', 'subjects.course_code', 'subjects.name')
            ->select(
                'subjects.id',
                'subjects.course_code',
                'subjects.name',
                DB::raw('count(sessions.id) as sessions_count')
            )
            ->orderByDesc('sessions_count')
            ->orderBy('subjects.course_code')
            ->get();

        $sessionsPerTutor = DB::table('users')
            ->leftJoin('sessions', 'sessions.tutor_id', '=', 'users.id')
            ->where('users.role', 'tutor')
            ->where('users.is_active', true)
            ->groupBy('users.id', 'users.name', 'users.headline')
            ->select(
                'users.id',
                'users.name',
                'users.headline',
                DB::raw('count(sessions.id) as sessions_count')
            )
            ->orderByDesc('sessions_count')
            ->orderBy('users.name')
            ->get();

        $ratingsPerTutor = DB::table('users')
            ->leftJoin('ratings', 'ratings.tutor_id', '=', 'users.id')
            ->where('users.role', 'tutor')
            ->where('users.is_active', true)
            ->groupBy('users.id')
            ->select(
                'users.id',
                DB::raw('count(ratings.id) as ratings_count'),
                DB::raw('avg(ratings.score) as average_rating')
            )
            ->get()
            ->keyBy('id');

        $tutors = $sessionsPerTutor->map(function ($tutor) use ($ratingsPerTutor) {
            $rating = $ratingsPerTutor->get($tutor->id);

            $tutor->ratings_count = (int) ($rating->ratings_count ?? 0);
            $tutor->average_rating = $rating && $rating->average_rating !== null
                ? round((float) $rating->average_rating, 2)
                : null;

            return $tutor;
        });

        $totals = [
            'sessions' => DB::table('sessions')->count(),
            'completed' => DB::table('sessions')->where('status', 'completed')->count(),
            'scheduled' => DB::table('sessions')->where('status', 'scheduled')->count(),
            'ratings' => DB::table('ratings')->count(),
            'average' => DB::table('ratings')->avg('score'),
            'tutors' => $tutors->count(),
            'tutors_without_sessions' => $tutors->where('sessions_count', 0)->count(),
        ];

        return view('adviser.report', [
            'subjects' => $subjects,
            'tutors' => $tutors,
            'totals' => $totals,
            'subjectChart' => [
                'labels' => $subjects->pluck('course_code'),
                'values' => $subjects->pluck('sessions_count'),
            ],
            'tutorChart' => [
                'labels' => $tutors->pluck('name'),
                'values' => $tutors->pluck('sessions_count'),
            ],
        ]);
    }
}
