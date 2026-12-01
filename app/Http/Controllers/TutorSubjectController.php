<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TutorSubjectController extends Controller
{
    /**
     * Read: the subjects this tutor teaches, plus the ones still available.
     */
    public function index(Request $request): View
    {
        $tutor = $request->user();
        $current = $tutor->subjects()->orderBy('course_code')->get();

        $available = Subject::active()
            ->whereNotIn('id', $current->pluck('id'))
            ->orderBy('course_code')
            ->get();

        return view('tutor.subjects', [
            'tutor' => $tutor,
            'current' => $current,
            'available' => $available,
        ]);
    }

    /**
     * Create: attach a subject to the signed-in tutor (insert into tutor_subjects).
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'subject_id' => ['required', 'integer', 'exists:subjects,id'],
        ]);

        $tutor = $request->user();

        $subject = Subject::active()->find($data['subject_id']);

        if (! $subject) {
            throw ValidationException::withMessages([
                'subject_id' => 'That subject is no longer available.',
            ]);
        }

        if ($tutor->subjects()->where('subjects.id', $subject->id)->exists()) {
            throw ValidationException::withMessages([
                'subject_id' => 'You already teach that subject.',
            ]);
        }

        try {
            $tutor->subjects()->attach($subject->id);
        } catch (QueryException $e) {
            // The unique(tutor_id, subject_id) index caught a duplicate.
            throw ValidationException::withMessages([
                'subject_id' => 'You already teach that subject.',
            ]);
        }

        return redirect()
            ->route('tutor.subjects.index')
            ->with('status', $subject->course_code.' added to your subjects.');
    }

    /**
     * Delete: remove one of the signed-in tutor's own subject links.
     */
    public function destroy(Request $request, Subject $subject): RedirectResponse
    {
        $link = $request->user()
            ->tutorSubjects()
            ->where('subject_id', $subject->id)
            ->first();

        // A tutor can only delete their own link, never another tutor's.
        abort_unless($link, 404);

        $link->delete();

        return redirect()
            ->route('tutor.subjects.index')
            ->with('status', $subject->course_code.' removed from your subjects.');
    }
}
