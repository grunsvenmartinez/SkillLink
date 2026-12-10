<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class BadgeController extends Controller
{
    /**
     * The student's badge shelf: one card per completed session, newest first.
     */
    public function index(Request $request): View
    {
        $badges = $request->user()
            ->badges()
            ->with(['badge.subject', 'tutor'])
            ->orderByDesc('awarded_at')
            ->orderByDesc('id')
            ->get();

        return view('badges.index', [
            'badges' => $badges,
            'subjectCount' => $badges->pluck('subject_id')->unique()->count(),
            'perSubject' => $badges->countBy('subject_id'),
        ]);
    }
}
