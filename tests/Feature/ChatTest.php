<?php

namespace Tests\Feature;

use App\Models\AvailabilitySlot;
use App\Models\BookingRequest;
use App\Models\Message;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChatTest extends TestCase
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

    private function booking(string $status = BookingRequest::STATUS_ACCEPTED): BookingRequest
    {
        return BookingRequest::create([
            'student_id' => $this->student->id,
            'tutor_id' => $this->tutor->id,
            'subject_id' => $this->subject->id,
            'availability_slot_id' => $this->slot->id,
            'status' => $status,
            'responded_at' => $status === BookingRequest::STATUS_ACCEPTED ? now() : null,
        ]);
    }

    public function test_the_student_and_the_tutor_can_open_the_chat(): void
    {
        $booking = $this->booking();

        $this->actingAs($this->student)->get(route('chats.show', $booking))->assertOk();
        $this->actingAs($this->tutor)->get(route('chats.show', $booking))->assertOk();
    }

    public function test_a_pending_request_has_no_chat_yet(): void
    {
        $booking = $this->booking(BookingRequest::STATUS_PENDING);

        $this->actingAs($this->student)->get(route('chats.show', $booking))->assertNotFound();
        $this->actingAs($this->tutor)->get(route('chats.show', $booking))->assertNotFound();
    }

    public function test_outsiders_and_the_adviser_cannot_open_or_write_in_the_chat(): void
    {
        $booking = $this->booking();
        $outsider = User::factory()->student()->create();
        $adviser = User::factory()->adviser()->create();

        foreach ([$outsider, $adviser] as $user) {
            $this->actingAs($user)->get(route('chats.show', $booking))->assertNotFound();
            $this->actingAs($user)->post(route('chats.store', $booking), ['body' => 'Hello'])->assertNotFound();
        }

        $this->assertSame(0, Message::count());
    }

    public function test_both_sides_can_send_a_message(): void
    {
        $booking = $this->booking();

        $this->actingAs($this->student)
            ->post(route('chats.store', $booking), ['body' => 'Hi, see you at the library.'])
            ->assertSessionHasNoErrors();

        $this->actingAs($this->tutor)
            ->post(route('chats.store', $booking), ['body' => 'Confirmed, 2nd floor.'])
            ->assertSessionHasNoErrors();

        $this->assertSame(2, Message::where('booking_request_id', $booking->id)->count());
        $this->assertDatabaseHas('messages', [
            'booking_request_id' => $booking->id,
            'sender_id' => $this->student->id,
            'body' => 'Hi, see you at the library.',
        ]);
    }

    public function test_a_message_cannot_be_empty_or_too_long(): void
    {
        $booking = $this->booking();

        $this->actingAs($this->student)
            ->post(route('chats.store', $booking), ['body' => ''])
            ->assertSessionHasErrors('body');

        $this->actingAs($this->student)
            ->post(route('chats.store', $booking), ['body' => str_repeat('a', 1001)])
            ->assertSessionHasErrors('body');

        $this->assertSame(0, Message::count());
    }

    public function test_opening_the_chat_marks_the_other_side_messages_as_read(): void
    {
        $booking = $this->booking();

        $this->actingAs($this->student)->post(route('chats.store', $booking), ['body' => 'Hello tutor']);

        $this->actingAs($this->tutor)->get(route('chats.show', $booking))->assertOk();

        $this->assertNotNull(Message::firstWhere('sender_id', $this->student->id)->read_at);
    }

    public function test_the_conversation_list_shows_only_accepted_requests_of_that_user(): void
    {
        $accepted = $this->booking();
        $pending = BookingRequest::create([
            'student_id' => $this->student->id,
            'tutor_id' => $this->tutor->id,
            'subject_id' => $this->subject->id,
            'availability_slot_id' => $this->slot->id,
            'status' => BookingRequest::STATUS_PENDING,
        ]);

        $otherStudent = User::factory()->student()->create();

        $this->actingAs($this->student)
            ->get(route('chats.index'))
            ->assertOk()
            ->assertSee(route('chats.show', $accepted), false)
            ->assertDontSee(route('chats.show', $pending), false);

        $this->actingAs($otherStudent)
            ->get(route('chats.index'))
            ->assertOk()
            ->assertDontSee(route('chats.show', $accepted), false);
    }
}
