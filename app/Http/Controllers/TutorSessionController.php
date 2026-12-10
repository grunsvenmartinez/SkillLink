<?php

namespace App\Http\Controllers;

use App\Models\Session;
use App\Support\BadgeAwarder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TutorSessionController extends Controller
{
    /**
     * The tutor's sessions: scheduled ones they can complete, and completed ones
     * with the student's rating.
     */
    public function index(Request $request): View
    {
        $sessions = $request->user()
            ->sessionsAsTutor()
            ->with(['student', 'subject', 'rating', 'badge'])
            ->orderBy('starts_at')
            ->get();

        return view('tutor.sessions', [
            'scheduled' => $sessions->where('status', Session::STATUS_SCHEDULED)->values(),
            'completed' => $sessions->where('status', Session::STATUS_COMPLETED)->values(),
        ]);
    }

    /**
     * Move a session from scheduled to completed, which is what unlocks the
     * student's single rating for it.
     */
    public function complete(Request $request, Session $session): RedirectResponse
    {
        abort_unless($session->tutor_id === $request->user()->id, 404);

        if ($session->status !== Session::STATUS_SCHEDULED) {
            return back()->withErrors([
                'session' => 'Only a scheduled session can be marked as completed.',
            ]);
        }

        // Completing the session and giving the badge happen together.
        DB::transaction(function () use ($session) {
            $session->update([
                'status' => Session::STATUS_COMPLETED,
                'completed_at' => now(),
            ]);

            BadgeAwarder::awardFor($session->fresh());
        });

        return back()->with('status', 'Session marked completed. '
            .$session->student->name.' earned the '.$session->subject->course_code
            .' badge and can now rate it.');
    }
}
