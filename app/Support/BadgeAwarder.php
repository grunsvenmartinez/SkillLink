<?php

namespace App\Support;

use App\Models\Badge;
use App\Models\Session;
use App\Models\StudentBadge;
use Illuminate\Support\Facades\DB;

class BadgeAwarder
{
    /**
     * Give the student the badge for a completed session.
     *
     * Safe to call more than once: unique(session_id) means one session gives
     * one badge. Returns null for a session that is not completed yet.
     */
    public static function awardFor(Session $session): ?StudentBadge
    {
        if (! $session->isCompleted()) {
            return null;
        }

        $existing = StudentBadge::where('session_id', $session->id)->first();

        if ($existing) {
            return $existing;
        }

        $badge = Badge::forSubject($session->subject);

        return DB::transaction(function () use ($session, $badge) {
            // The reference needs the new row id, so it is filled in after insert.
            $earned = StudentBadge::create([
                'badge_id' => $badge->id,
                'student_id' => $session->student_id,
                'tutor_id' => $session->tutor_id,
                'subject_id' => $session->subject_id,
                'session_id' => $session->id,
                'awarded_at' => $session->completed_at ?? now(),
            ]);

            $earned->update([
                'reference' => sprintf('SKL-%s-%04d', $session->subject->course_code, $earned->id),
            ]);

            return $earned->fresh();
        });
    }

    /**
     * Give badges for completed sessions that do not have one yet. This is used
     * by `php artisan badges:backfill` for sessions completed before the badge
     * system existed.
     */
    public static function backfill(): int
    {
        $count = 0;

        Session::query()
            ->completed()
            ->whereDoesntHave('badge')
            ->with(['subject', 'tutor'])
            ->chunkById(100, function ($sessions) use (&$count) {
                foreach ($sessions as $session) {
                    if (static::awardFor($session)) {
                        $count++;
                    }
                }
            });

        return $count;
    }
}
