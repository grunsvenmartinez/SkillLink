<?php

namespace App\Http\Controllers;

use App\Models\Rating;
use App\Models\Session;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class RatingController extends Controller
{
    /**
     * One rating per completed session, written only by that session's student.
     * The average rating is never stored — it is always aggregated from here.
     */
    public function store(Request $request, Session $session): RedirectResponse
    {
        // Only the student who attended the session may rate it.
        abort_unless($session->student_id === $request->user()->id, 404);

        $data = $request->validate([
            'score' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:500'],
        ]);

        if (! $session->isCompleted()) {
            throw ValidationException::withMessages([
                'score' => 'You can only rate a session after it has been completed.',
            ]);
        }

        if ($session->rating()->exists()) {
            throw ValidationException::withMessages([
                'score' => 'You already rated this session.',
            ]);
        }

        try {
            Rating::create([
                'session_id' => $session->id,
                'student_id' => $session->student_id,
                'tutor_id' => $session->tutor_id,
                'score' => $data['score'],
                'comment' => $data['comment'] ?? null,
            ]);
        } catch (QueryException $e) {
            // unique(session_id) caught a duplicate submission.
            throw ValidationException::withMessages([
                'score' => 'You already rated this session.',
            ]);
        }

        return redirect()
            ->route('bookings.index')
            ->with('status', 'Thanks — your rating was saved.');
    }
}
