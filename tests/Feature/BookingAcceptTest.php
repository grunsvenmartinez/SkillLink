<?php

namespace Tests\Feature;

use App\Models\AvailabilitySlot;
use App\Models\BookingRequest;
use App\Models\Session;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingAcceptTest extends TestCase
{
    use RefreshDatabase;

    private User $tutor;

    private User $student;

    private Subject $subject;

    private AvailabilitySlot $slot;

    protected function setUp(): void
    {
        parent::setUp();

        $this->tutor = User::factory()->tutor()->create();
        $this->student = User::factory()->student()->create();

        $this->subject = Subject::create([
            'course_code' => 'IT210',
            'name' => 'Database Management Systems',
            'is_active' => true,
        ]);

        $this->tutor->subjects()->attach($this->subject->id);

        $this->slot = AvailabilitySlot::create([
            'tutor_id' => $this->tutor->id,
            'starts_at' => now()->addDays(2)->setTime(10, 0),
            'ends_at' => now()->addDays(2)->setTime(11, 0),
            'is_booked' => false,
        ]);
    }

    private function pendingRequest(?User $student = null): BookingRequest
    {
        return BookingRequest::create([
            'student_id' => ($student ?? $this->student)->id,
            'tutor_id' => $this->tutor->id,
            'subject_id' => $this->subject->id,
            'availability_slot_id' => $this->slot->id,
            'status' => BookingRequest::STATUS_PENDING,
        ]);
    }

    public function test_accepting_creates_the_session_books_the_slot_and_updates_the_request(): void
    {
        $booking = $this->pendingRequest();

        $response = $this->actingAs($this->tutor)
            ->post(route('tutor.requests.accept', $booking), [
                'meetup_location' => 'Library, 2nd floor',
            ]);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();

        // 1. the session
        $this->assertDatabaseHas('sessions', [
            'booking_request_id' => $booking->id,
            'student_id' => $this->student->id,
            'tutor_id' => $this->tutor->id,
            'subject_id' => $this->subject->id,
            'availability_slot_id' => $this->slot->id,
            'meetup_location' => 'Library, 2nd floor',
            'status' => Session::STATUS_SCHEDULED,
        ]);

        // 2. the slot is taken
        $this->assertTrue($this->slot->fresh()->is_booked);

        // 3. the request is answered
        $this->assertSame(BookingRequest::STATUS_ACCEPTED, $booking->fresh()->status);
        $this->assertNotNull($booking->fresh()->responded_at);

        $this->assertSame(1, Session::count());
    }

    public function test_a_session_link_is_also_accepted(): void
    {
        $booking = $this->pendingRequest();

        $this->actingAs($this->tutor)
            ->post(route('tutor.requests.accept', $booking), [
                'session_link' => 'https://meet.example.com/skilllink',
            ])
            ->assertSessionHasNoErrors();

        $this->assertSame(
            'https://meet.example.com/skilllink',
            Session::firstWhere('booking_request_id', $booking->id)->session_link
        );
    }

    public function test_accepting_requires_a_link_or_a_meetup_location(): void
    {
        $booking = $this->pendingRequest();

        $this->actingAs($this->tutor)
            ->post(route('tutor.requests.accept', $booking), [])
            ->assertSessionHasErrors(['session_link', 'meetup_location']);

        $this->assertSame(0, Session::count());
        $this->assertFalse($this->slot->fresh()->is_booked);
        $this->assertSame(BookingRequest::STATUS_PENDING, $booking->fresh()->status);
    }

    public function test_only_one_of_two_requests_for_the_same_slot_can_be_accepted(): void
    {
        $first = $this->pendingRequest();
        $second = $this->pendingRequest(User::factory()->student()->create());

        $this->actingAs($this->tutor)
            ->post(route('tutor.requests.accept', $first), ['session_link' => 'https://meet.example.com/first'])
            ->assertSessionHasNoErrors();

        $this->actingAs($this->tutor)
            ->post(route('tutor.requests.accept', $second), ['session_link' => 'https://meet.example.com/second'])
            ->assertSessionHasErrors('accept');

        // The whole second transaction rolled back: no session, no status change.
        $this->assertSame(1, Session::count());
        $this->assertDatabaseMissing('sessions', ['booking_request_id' => $second->id]);

        $this->assertSame(BookingRequest::STATUS_ACCEPTED, $first->fresh()->status);
        $this->assertSame(BookingRequest::STATUS_PENDING, $second->fresh()->status);
        $this->assertTrue($this->slot->fresh()->is_booked);
    }

    public function test_a_request_cannot_be_accepted_twice(): void
    {
        $booking = $this->pendingRequest();

        $this->actingAs($this->tutor)
            ->post(route('tutor.requests.accept', $booking), ['meetup_location' => 'Library'])
            ->assertSessionHasNoErrors();

        $this->actingAs($this->tutor)
            ->post(route('tutor.requests.accept', $booking), ['meetup_location' => 'Library'])
            ->assertSessionHasErrors('accept');

        $this->assertSame(1, Session::where('booking_request_id', $booking->id)->count());
        $this->assertSame(BookingRequest::STATUS_ACCEPTED, $booking->fresh()->status);
    }

    public function test_a_past_slot_cannot_be_accepted(): void
    {
        $this->slot->update([
            'starts_at' => now()->subDays(2),
            'ends_at' => now()->subDays(2)->addHour(),
        ]);

        $booking = $this->pendingRequest();

        $this->actingAs($this->tutor)
            ->post(route('tutor.requests.accept', $booking), ['meetup_location' => 'Library'])
            ->assertSessionHasErrors('accept');

        $this->assertSame(0, Session::count());
        $this->assertFalse($this->slot->fresh()->is_booked);
        $this->assertSame(BookingRequest::STATUS_PENDING, $booking->fresh()->status);
    }

    public function test_another_tutor_cannot_accept_the_request(): void
    {
        $booking = $this->pendingRequest();
        $otherTutor = User::factory()->tutor()->create();

        $this->actingAs($otherTutor)
            ->post(route('tutor.requests.accept', $booking), ['meetup_location' => 'Library'])
            ->assertNotFound();

        $this->assertSame(0, Session::count());
        $this->assertSame(BookingRequest::STATUS_PENDING, $booking->fresh()->status);
    }

    public function test_a_student_cannot_accept_a_request(): void
    {
        $booking = $this->pendingRequest();

        $this->actingAs($this->student)
            ->post(route('tutor.requests.accept', $booking), ['meetup_location' => 'Library'])
            ->assertForbidden();

        $this->assertSame(0, Session::count());
        $this->assertSame(BookingRequest::STATUS_PENDING, $booking->fresh()->status);
    }

    public function test_declining_keeps_the_slot_open(): void
    {
        $booking = $this->pendingRequest();

        $this->actingAs($this->tutor)
            ->post(route('tutor.requests.decline', $booking))
            ->assertSessionHasNoErrors();

        $this->assertSame(BookingRequest::STATUS_DECLINED, $booking->fresh()->status);
        $this->assertFalse($this->slot->fresh()->is_booked);
    }
}
