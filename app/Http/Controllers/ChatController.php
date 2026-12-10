<?php

namespace App\Http\Controllers;

use App\Models\BookingRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ChatController extends Controller
{
    /**
     * Every conversation the signed-in student or tutor can open: one per
     * accepted booking request, most recently answered first.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $chats = BookingRequest::query()
            ->where('status', BookingRequest::STATUS_ACCEPTED)
            ->where(function ($query) use ($user) {
                $query->where('student_id', $user->id)
                    ->orWhere('tutor_id', $user->id);
            })
            ->with(['student', 'tutor', 'subject', 'availabilitySlot', 'messages.sender'])
            ->withCount(['messages as unread_count' => function ($query) use ($user) {
                $query->where('sender_id', '!=', $user->id)->whereNull('read_at');
            }])
            ->orderByDesc('responded_at')
            ->get();

        return view('chat.index', ['chats' => $chats]);
    }

    /**
     * One conversation. Opening it marks the other person's messages as read.
     */
    public function show(Request $request, BookingRequest $bookingRequest): View
    {
        $this->authoriseParticipant($request, $bookingRequest);

        $bookingRequest->load(['student', 'tutor', 'subject', 'availabilitySlot']);

        $bookingRequest->messages()
            ->where('sender_id', '!=', $request->user()->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return view('chat.show', [
            'booking' => $bookingRequest,
            'messages' => $bookingRequest->messages()->with('sender')->orderBy('id')->get(),
            'other' => $bookingRequest->otherParty($request->user()),
        ]);
    }

    /**
     * Save a new message from either side of the conversation.
     */
    public function store(Request $request, BookingRequest $bookingRequest): RedirectResponse
    {
        $this->authoriseParticipant($request, $bookingRequest);

        $data = $request->validate([
            'body' => ['required', 'string', 'max:1000'],
        ]);

        $bookingRequest->messages()->create([
            'sender_id' => $request->user()->id,
            'body' => $data['body'],
        ]);

        return redirect()
            ->route('chats.show', $bookingRequest)
            ->with('status', 'Message sent.');
    }

    /**
     * Only the student and the tutor of an accepted request may chat. Pending,
     * declined and cancelled requests, and every outsider, get a 404.
     */
    private function authoriseParticipant(Request $request, BookingRequest $bookingRequest): void
    {
        abort_unless($bookingRequest->isAccepted(), 404);
        abort_unless($bookingRequest->involves($request->user()), 404);
    }
}
