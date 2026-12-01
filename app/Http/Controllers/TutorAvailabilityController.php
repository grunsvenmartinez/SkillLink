<?php

namespace App\Http\Controllers;

use App\Models\AvailabilitySlot;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TutorAvailabilityController extends Controller
{
    /**
     * Read: the tutor's own slots, split into upcoming and past.
     */
    public function index(Request $request): View
    {
        $slots = $request->user()
            ->availabilitySlots()
            ->orderBy('starts_at')
            ->get();

        $upcoming = $slots->filter(fn (AvailabilitySlot $slot) => $slot->ends_at->isFuture())->values();
        $past = $slots->reject(fn (AvailabilitySlot $slot) => $slot->ends_at->isFuture())->values();

        return view('tutor.availability', [
            'upcoming' => $upcoming,
            'past' => $past,
            'groupedUpcoming' => $upcoming->groupBy(fn (AvailabilitySlot $slot) => $slot->starts_at->format('l, F j, Y')),
        ]);
    }

    /**
     * Create: open one slot for the signed-in tutor.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i'],
        ]);

        $startsAt = Carbon::createFromFormat('Y-m-d H:i', $data['date'].' '.$data['start_time']);
        $endsAt = Carbon::createFromFormat('Y-m-d H:i', $data['date'].' '.$data['end_time']);

        if ($endsAt->lessThanOrEqualTo($startsAt)) {
            throw ValidationException::withMessages([
                'end_time' => 'The end time must be after the start time.',
            ]);
        }

        if ($startsAt->isPast()) {
            throw ValidationException::withMessages([
                'start_time' => 'A slot has to start in the future.',
            ]);
        }

        $tutor = $request->user();

        // Two ranges overlap when one starts before the other ends and ends after
        // the other starts. Exact duplicates are covered by this too.
        $overlaps = $tutor->availabilitySlots()
            ->where('starts_at', '<', $endsAt)
            ->where('ends_at', '>', $startsAt)
            ->exists();

        if ($overlaps) {
            throw ValidationException::withMessages([
                'start_time' => 'That time overlaps a slot you already opened.',
            ]);
        }

        try {
            $tutor->availabilitySlots()->create([
                'starts_at' => $startsAt,
                'ends_at' => $endsAt,
                'is_booked' => false,
            ]);
        } catch (QueryException $e) {
            // unique(tutor_id, starts_at) caught a race with another request.
            throw ValidationException::withMessages([
                'start_time' => 'You already opened a slot at that exact time.',
            ]);
        }

        return redirect()
            ->route('tutor.availability.index')
            ->with('status', 'Slot opened for '.$startsAt->format('D, M j \a\t g:i A').'.');
    }

    /**
     * Delete: remove one of the tutor's own slots, unless a student already booked it.
     */
    public function destroy(Request $request, AvailabilitySlot $availabilitySlot): RedirectResponse
    {
        // Only the tutor who owns the slot may delete it.
        abort_unless($availabilitySlot->tutor_id === $request->user()->id, 404);

        if ($availabilitySlot->is_booked) {
            return redirect()
                ->route('tutor.availability.index')
                ->withErrors(['slot' => 'That slot is already booked, so it cannot be removed.']);
        }

        $availabilitySlot->delete();

        return redirect()
            ->route('tutor.availability.index')
            ->with('status', 'Slot removed.');
    }
}
