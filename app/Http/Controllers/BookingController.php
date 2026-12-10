<?php

namespace App\Http\Controllers;

use App\Models\AvailabilitySlot;
use App\Models\BookingRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BookingController extends Controller
{
    /**
     * The student's own booking requests and, once accepted, the session details.
     */
    public function index(Request $request): View
    {
        $bookings = $request->user()
            ->bookingRequestsAsStudent()
            ->with(['tutor', 'subject', 'availabilitySlot', 'session.rating', 'session.badge.badge'])
            ->orderByDesc('created_at')
            ->get();

        return view('booking.index', ['bookings' => $bookings]);
    }

    /**
     * Create: a student requests one of a tutor's open slots for one of the
     * subjects that tutor teaches.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'tutor_id' => ['required', 'integer', 'exists:users,id'],
            'subject_id' => ['required', 'integer', 'exists:subjects,id'],
            'availability_slot_id' => ['required', 'integer', 'exists:availability_slots,id'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $tutor = User::findOrFail($data['tutor_id']);

        if (! $tutor->isTutor() || ! $tutor->is_active) {
            abort(404);
        }

        // The subject has to be one this tutor actually teaches.
        if (! $tutor->subjects()->where('subjects.id', $data['subject_id'])->exists()) {
            throw ValidationException::withMessages([
                'subject_id' => 'That tutor does not teach the selected subject.',
            ]);
        }

        $slot = AvailabilitySlot::findOrFail($data['availability_slot_id']);

        // The slot has to belong to this tutor and still be free.
        if ($slot->tutor_id !== $tutor->id) {
            throw ValidationException::withMessages([
                'availability_slot_id' => 'That slot does not belong to this tutor.',
            ]);
        }

        if ($slot->is_booked || ! $slot->starts_at->isFuture()) {
            throw ValidationException::withMessages([
                'availability_slot_id' => 'That slot is no longer available.',
            ]);
        }

        $student = $request->user();

        $alreadyRequested = BookingRequest::query()
            ->where('student_id', $student->id)
            ->where('availability_slot_id', $slot->id)
            ->where('status', BookingRequest::STATUS_PENDING)
            ->exists();

        if ($alreadyRequested) {
            throw ValidationException::withMessages([
                'availability_slot_id' => 'You already have a pending request for that slot.',
            ]);
        }

        BookingRequest::create([
            'student_id' => $student->id,
            'tutor_id' => $tutor->id,
            'subject_id' => $data['subject_id'],
            'availability_slot_id' => $slot->id,
            'status' => BookingRequest::STATUS_PENDING,
            'note' => $data['note'] ?? null,
        ]);

        return redirect()
            ->route('bookings.index')
            ->with('status', 'Booking request sent to '.$tutor->name.'.');
    }
}
