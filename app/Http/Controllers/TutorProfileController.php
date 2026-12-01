<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TutorProfileController extends Controller
{
    /**
     * Tutor home: current profile, listed subjects and open slots.
     */
    public function dashboard(Request $request): View
    {
        $tutor = $request->user()->load(['subjects', 'availabilitySlots']);

        return view('tutor.dashboard', [
            'tutor' => $tutor,
            'openSlots' => $tutor->availabilitySlots->filter(fn ($slot) => $slot->isOpen())->count(),
            'pendingRequests' => $request->user()->bookingRequestsAsTutor()->pending()->count(),
            'averageRating' => $request->user()->ratingsReceived()->avg('score'),
            'ratingCount' => $request->user()->ratingsReceived()->count(),
        ]);
    }

    public function edit(Request $request): View
    {
        return view('tutor.profile', ['tutor' => $request->user()]);
    }

    /**
     * Update the tutor-facing part of the profile. Name and email stay on the
     * account settings page so there is one place to change them.
     */
    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'headline' => ['nullable', 'string', 'max:120'],
            'bio' => ['nullable', 'string', 'max:1000'],
        ]);

        $request->user()->update($data);

        return redirect()
            ->route('tutor.profile.edit')
            ->with('status', 'Tutor profile updated.');
    }
}
