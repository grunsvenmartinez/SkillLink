<?php

namespace Tests\Feature;

use App\Models\Subject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    private const STUDENT_ONLY = [
        '/search',
        '/bookings',
        '/badges',
    ];

    private const TUTOR_ONLY = [
        '/tutor/dashboard',
        '/tutor/profile',
        '/tutor/subjects',
        '/tutor/availability',
        '/tutor/requests',
        '/tutor/sessions',
    ];

    private const ADVISER_ONLY = [
        '/adviser/report',
    ];

    public function test_guests_are_redirected_from_every_protected_area(): void
    {
        foreach (array_merge(self::STUDENT_ONLY, self::TUTOR_ONLY, self::ADVISER_ONLY, ['/dashboard']) as $uri) {
            $this->get($uri)->assertRedirect('/login');
        }
    }

    public function test_students_cannot_open_tutor_or_adviser_areas(): void
    {
        $student = User::factory()->student()->create();

        foreach (array_merge(self::TUTOR_ONLY, self::ADVISER_ONLY) as $uri) {
            $this->actingAs($student)->get($uri)->assertForbidden();
        }
    }

    public function test_tutors_cannot_open_student_or_adviser_areas(): void
    {
        $tutor = User::factory()->tutor()->create();

        foreach (array_merge(self::STUDENT_ONLY, self::ADVISER_ONLY) as $uri) {
            $this->actingAs($tutor)->get($uri)->assertForbidden();
        }

        foreach (self::TUTOR_ONLY as $uri) {
            $this->actingAs($tutor)->get($uri)->assertOk();
        }
    }

    public function test_the_adviser_can_open_the_report_and_nothing_else(): void
    {
        $adviser = User::factory()->adviser()->create();

        $this->actingAs($adviser)->get('/adviser/report')->assertOk();

        foreach (array_merge(self::STUDENT_ONLY, self::TUTOR_ONLY) as $uri) {
            $this->actingAs($adviser)->get($uri)->assertForbidden();
        }
    }

    public function test_students_land_on_the_course_search_dashboard(): void
    {
        $student = User::factory()->student()->create();

        $this->actingAs($student)->get('/dashboard')->assertRedirect('/search');
        $this->actingAs($student)->get('/search')->assertOk();
    }

    public function test_role_middleware_also_blocks_writes_not_just_page_views(): void
    {
        $student = User::factory()->student()->create();
        $subject = Subject::create(['course_code' => 'IT210', 'name' => 'Database Management Systems']);

        $this->actingAs($student)
            ->post('/tutor/subjects', ['subject_id' => $subject->id])
            ->assertForbidden();

        $this->actingAs($student)
            ->post('/tutor/availability', ['date' => now()->addDay()->toDateString(), 'start_time' => '10:00', 'end_time' => '11:00'])
            ->assertForbidden();

        $this->assertDatabaseCount('tutor_subjects', 0);
        $this->assertDatabaseCount('availability_slots', 0);
    }

    public function test_a_student_cannot_view_another_students_booking_list_as_a_tutor_page(): void
    {
        $student = User::factory()->student()->create();

        // /bookings is student-only, so a tutor hitting it is refused, and a
        // student cannot reach the tutor accept screen.
        $tutor = User::factory()->tutor()->create();

        $this->actingAs($student)->get('/tutor/requests')->assertForbidden();
        $this->actingAs($tutor)->get('/bookings')->assertForbidden();
    }
}
