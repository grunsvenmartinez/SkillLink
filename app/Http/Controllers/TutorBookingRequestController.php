<?php

namespace App\Http\Controllers;

use App\Exceptions\BookingConflictException;
use App\Models\AvailabilitySlot;
use App\Models\BookingRequest;
use App\Models\Session;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TutorBookingRequestController extends Controller
{
    /**
     * The tutor accept screen: requests waiting for an answer, plus recent history.
     */
    public function index(Request $request): View
    {
        $tutor = $request->user();

        $pending = $tutor->bookingRequestsAsTutor()
            ->pending()
            ->with(['student', 'subject', 'availabilitySlot'])
            ->get()
            ->sortBy(fn (BookingRequest $booking) => $booking->availabilitySlot->starts_at)
            ->values();

        $history = $tutor->bookingRequestsAsTutor()
            ->whereIn('status', [BookingRequest::STATUS_ACCEPTED, BookingRequest::STATUS_DECLINED])
            ->with(['student', 'subject', 'availabilitySlot', 'session'])
            ->orderByDesc('responded_at')
            ->limit(10)
            ->get();

        return view('tutor.requests', [
            'pending' => $pending,
            'history' => $history,
        ]);
    }

    /**
     * Accept a request. One transaction across three tables:
     *   1. sessions          — the confirmed session row
     *   2. availability_slots — marks the slot as taken
     *   3. booking_requests   — status becomes accepted
     *
     * Both the request row and the slot row are locked with lockForUpdate(),
     * so if two students requested the same slot only the first accept wins;
     * the second sees is_booked = true and the whole transaction rolls back.
     */
    public function accept(Request $request, BookingRequest $bookingRequest): RedirectResponse
    {
        abort_unless($bookingRequest->tutor_id === $request->user()->id, 404);

        $data = $request->validate([
            'session_link' => ['nullable', 'url', 'max:255', 'required_without:meetup_location'],
            'meetup_location' => ['nullable', 'string', 'max:255', 'required_without:session_link'],
        ]);

        try {
            DB::transaction(function () use ($bookingRequest, $data) {
                $booking = BookingRequest::whereKey($bookingRequest->getKey())
                    ->lockForUpdate()
                    ->firstOrFail();

                if (! $booking->isPending()) {
                    throw new BookingConflictException('This request has already been answered.');
                }

                $slot = AvailabilitySlot::whereKey($booking->availability_slot_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($slot->is_booked) {
                    throw new BookingConflictException('That slot was already booked by another student. Decline this request instead.');
                }

                if (! $slot->starts_at->isFuture()) {
                    throw new BookingConflictException('That slot has already passed.');
                }

                // 2. the slot is now taken
                $slot->update(['is_booked' => true]);

                // 3. the request is answered
                $booking->update([
                    'status' => BookingRequest::STATUS_ACCEPTED,
                    'responded_at' => now(),
                ]);

                // 1. the session the student will attend
                Session::create([
                    'booking_request_id' => $booking->id,
                    'availability_slot_id' => $slot->id,
                    'student_id' => $booking->student_id,
                    'tutor_id' => $booking->tutor_id,
                    'subject_id' => $booking->subject_id,
                    'starts_at' => $slot->starts_at,
                    'ends_at' => $slot->ends_at,
                    'session_link' => $data['session_link'] ?? null,
                    'meetup_location' => $data['meetup_location'] ?? null,
                    'status' => Session::STATUS_SCHEDULED,
                ]);
            });
        } catch (BookingConflictException $e) {
            return back()->withErrors(['accept' => $e->getMessage()]);
        } catch (QueryException $e) {
            // unique(booking_request_id) and the other integrity guards.
            return back()->withErrors([
                'accept' => 'Could not confirm this booking. Please refresh the page and try again.',
            ]);
        }

        return back()->with('status', 'Request accepted. The session details are now on the student\'s bookings page.');
    }

    public function decline(Request $request, BookingRequest $bookingRequest): RedirectResponse
    {
        abort_unless($bookingRequest->tutor_id === $request->user()->id, 404);

        if (! $bookingRequest->isPending()) {
            return back()->withErrors(['accept' => 'This request has already been answered.']);
        }

        $bookingRequest->update([
            'status' => BookingRequest::STATUS_DECLINED,
            'responded_at' => now(),
        ]);

        return back()->with('status', 'Request declined. The slot stays open for other students.');
    }
}
