<?php

namespace Database\Seeders;

use App\Models\AvailabilitySlot;
use App\Models\BookingRequest;
use App\Models\Rating;
use App\Models\Session;
use App\Models\Subject;
use App\Models\User;
use App\Support\BadgeAwarder;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DemoActivitySeeder extends Seeder
{
    /**
     * Past tutoring activity so the adviser report has something to show on a
     * fresh `php artisan migrate --seed`.
     *
     * Coverage on purpose:
     *  - sessions across four different subjects
     *  - three tutors with sessions, Miguel with none (LEFT JOIN case)
     *  - one completed session left unrated, so rating can be demoed
     *  - one future scheduled session, so completion can be demoed
     */
    public function run(): void
    {
        $now = Carbon::now();

        $history = [
            [
                'tutor' => 'maria.santos@skillink.test',
                'subject' => 'IT210',
                'student' => 'bea.lopez@skillink.test',
                'days' => -7,
                'hour' => 10,
                'score' => 5,
                'comment' => 'Walked me through joins step by step.',
                'status' => Session::STATUS_COMPLETED,
            ],
            [
                'tutor' => 'maria.santos@skillink.test',
                'subject' => 'IT220',
                'student' => 'ken.tan@skillink.test',
                'days' => -14,
                'hour' => 14,
                'score' => 4,
                'comment' => 'Very clear on routing, ran out of time at the end.',
                'status' => Session::STATUS_COMPLETED,
            ],
            [
                'tutor' => 'paolo.reyes@skillink.test',
                'subject' => 'CS201',
                'student' => 'rica.mendoza@skillink.test',
                'days' => -3,
                'hour' => 10,
                'score' => 4,
                'comment' => 'Good drills on trees and recursion.',
                'status' => Session::STATUS_COMPLETED,
            ],
            [
                'tutor' => 'angela.cruz@skillink.test',
                'subject' => 'MATH101',
                'student' => 'nina.ocampo@skillink.test',
                'days' => -5,
                'hour' => 14,
                'score' => null,
                'comment' => null,
                'status' => Session::STATUS_COMPLETED,
            ],
            [
                'tutor' => 'maria.santos@skillink.test',
                'subject' => 'CS202',
                'student' => 'sam.villanueva@skillink.test',
                'days' => 3,
                'hour' => 16,
                'score' => null,
                'comment' => null,
                'status' => Session::STATUS_SCHEDULED,
            ],
        ];

        foreach ($history as $row) {
            $tutor = User::where('email', $row['tutor'])->first();
            $student = User::where('email', $row['student'])->first();
            $subject = Subject::where('course_code', $row['subject'])->first();

            if (! $tutor || ! $student || ! $subject) {
                continue;
            }

            $startsAt = $now->copy()->addDays($row['days'])->setTime($row['hour'], 0);
            $endsAt = $startsAt->copy()->addHour();

            $slot = AvailabilitySlot::firstOrCreate(
                ['tutor_id' => $tutor->id, 'starts_at' => $startsAt],
                ['ends_at' => $endsAt, 'is_booked' => true]
            );

            if (! $slot->is_booked) {
                $slot->update(['is_booked' => true]);
            }

            $booking = BookingRequest::firstOrCreate(
                ['availability_slot_id' => $slot->id, 'student_id' => $student->id],
                [
                    'tutor_id' => $tutor->id,
                    'subject_id' => $subject->id,
                    'status' => BookingRequest::STATUS_ACCEPTED,
                    'note' => 'Seeded demo session.',
                    'responded_at' => $startsAt->copy()->subDay(),
                ]
            );

            $session = Session::firstOrCreate(
                ['booking_request_id' => $booking->id],
                [
                    'availability_slot_id' => $slot->id,
                    'student_id' => $student->id,
                    'tutor_id' => $tutor->id,
                    'subject_id' => $subject->id,
                    'starts_at' => $startsAt,
                    'ends_at' => $endsAt,
                    'session_link' => 'https://meet.example.com/skilllink-'.strtolower($row['subject']),
                    'status' => $row['status'],
                    'completed_at' => $row['status'] === Session::STATUS_COMPLETED ? $endsAt->copy() : null,
                ]
            );

            if ($row['score'] !== null) {
                Rating::firstOrCreate(
                    ['session_id' => $session->id],
                    [
                        'student_id' => $student->id,
                        'tutor_id' => $tutor->id,
                        'score' => $row['score'],
                        'comment' => $row['comment'],
                    ]
                );
            }
        }

        // Seeded completed sessions earn their badges too.
        $badges = BadgeAwarder::backfill();

        $this->command->info('Demo activity seeded: '.Session::count().' sessions, '
            .Rating::count().' ratings, '.$badges.' badges');
    }
}
