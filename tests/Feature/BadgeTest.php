<?php

namespace Tests\Feature;

use App\Models\AvailabilitySlot;
use App\Models\Badge;
use App\Models\BookingRequest;
use App\Models\Session;
use App\Models\StudentBadge;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BadgeTest extends TestCase
{
    use RefreshDatabase;

    private User $tutor;

    private User $student;

    private Subject $subject;

    private Session $session;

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

        $slot = AvailabilitySlot::create([
            'tutor_id' => $this->tutor->id,
            'starts_at' => now()->subDay()->setTime(10, 0),
            'ends_at' => now()->subDay()->setTime(11, 0),
            'is_booked' => true,
        ]);

        $booking = BookingRequest::create([
            'student_id' => $this->student->id,
            'tutor_id' => $this->tutor->id,
            'subject_id' => $this->subject->id,
            'availability_slot_id' => $slot->id,
            'status' => BookingRequest::STATUS_ACCEPTED,
            'responded_at' => now()->subDays(2),
        ]);

        $this->session = Session::create([
            'booking_request_id' => $booking->id,
            'availability_slot_id' => $slot->id,
            'student_id' => $this->student->id,
            'tutor_id' => $this->tutor->id,
            'subject_id' => $this->subject->id,
            'starts_at' => $slot->starts_at,
            'ends_at' => $slot->ends_at,
            'status' => Session::STATUS_SCHEDULED,
        ]);
    }

    public function test_a_scheduled_session_has_no_badge(): void
    {
        $this->assertSame(0, StudentBadge::count());
        $this->assertSame(0, Badge::count());
    }

    public function test_completing_a_session_gives_the_student_its_badge(): void
    {
        $this->actingAs($this->tutor)
            ->post(route('tutor.sessions.complete', $this->session))
            ->assertSessionHasNoErrors();

        $this->assertSame(1, StudentBadge::count());

        $earned = StudentBadge::first();

        $this->assertSame($this->student->id, $earned->student_id);
        $this->assertSame($this->tutor->id, $earned->tutor_id);
        $this->assertSame($this->subject->id, $earned->subject_id);
        $this->assertSame($this->session->id, $earned->session_id);
        $this->assertSame('Database Management Systems Session Badge', $earned->badge->name);
        $this->assertTrue($earned->awarded_at->isSameDay(now()));
        $this->assertSame('SKL-IT210-0001', $earned->reference);
        $this->assertSame(Session::STATUS_COMPLETED, $this->session->fresh()->status);
    }

    public function test_a_session_can_only_be_completed_once(): void
    {
        $this->actingAs($this->tutor)->post(route('tutor.sessions.complete', $this->session));

        $this->actingAs($this->tutor)
            ->post(route('tutor.sessions.complete', $this->session))
            ->assertSessionHasErrors('session');

        $this->assertSame(1, StudentBadge::count());
    }

    public function test_a_second_completed_session_in_the_same_subject_reuses_the_badge(): void
    {
        $this->actingAs($this->tutor)->post(route('tutor.sessions.complete', $this->session));

        $slot = AvailabilitySlot::create([
            'tutor_id' => $this->tutor->id,
            'starts_at' => now()->subHours(3),
            'ends_at' => now()->subHours(2),
            'is_booked' => true,
        ]);

        $booking = BookingRequest::create([
            'student_id' => $this->student->id,
            'tutor_id' => $this->tutor->id,
            'subject_id' => $this->subject->id,
            'availability_slot_id' => $slot->id,
            'status' => BookingRequest::STATUS_ACCEPTED,
            'responded_at' => now()->subDay(),
        ]);

        $second = Session::create([
            'booking_request_id' => $booking->id,
            'availability_slot_id' => $slot->id,
            'student_id' => $this->student->id,
            'tutor_id' => $this->tutor->id,
            'subject_id' => $this->subject->id,
            'starts_at' => $slot->starts_at,
            'ends_at' => $slot->ends_at,
            'status' => Session::STATUS_SCHEDULED,
        ]);

        $this->actingAs($this->tutor)->post(route('tutor.sessions.complete', $second));

        $this->assertSame(1, Badge::count());
        $this->assertSame(2, StudentBadge::count());
    }

    public function test_the_student_sees_own_badges_and_nobody_else_does(): void
    {
        $this->actingAs($this->tutor)->post(route('tutor.sessions.complete', $this->session));

        $other = User::factory()->student()->create();

        $this->actingAs($this->student)
            ->get(route('badges.index'))
            ->assertOk()
            ->assertSee('Database Management Systems', false)
            ->assertSee($this->tutor->name, false)
            ->assertSee('SKL-IT210-0001', false);

        $this->actingAs($other)
            ->get(route('badges.index'))
            ->assertOk()
            ->assertDontSee('SKL-IT210-0001', false);
    }

    public function test_the_badge_sits_on_the_profile_page(): void
    {
        $this->actingAs($this->tutor)->post(route('tutor.sessions.complete', $this->session));

        $this->actingAs($this->student)
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('Badge shelf', false)
            ->assertSee('Database Management Systems', false);
    }

    public function test_only_students_can_open_the_badge_page(): void
    {
        $this->get(route('badges.index'))->assertRedirect('/login');

        $this->actingAs($this->tutor)->get(route('badges.index'))->assertForbidden();
        $this->actingAs(User::factory()->adviser()->create())->get(route('badges.index'))->assertForbidden();
    }

    public function test_the_backfill_command_gives_badges_for_old_completed_sessions(): void
    {
        // A completed session from before the badge system existed.
        $this->session->update([
            'status' => Session::STATUS_COMPLETED,
            'completed_at' => now()->subDays(3),
        ]);

        $this->assertSame(0, StudentBadge::count());

        $this->artisan('badges:backfill')->assertSuccessful();

        $this->assertSame(1, StudentBadge::count());
        $this->assertTrue(StudentBadge::first()->awarded_at->isSameDay(now()->subDays(3)));

        // Running it again changes nothing.
        $this->artisan('badges:backfill')->assertSuccessful();
        $this->assertSame(1, StudentBadge::count());
    }
}
