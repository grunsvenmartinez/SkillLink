<?php

namespace Database\Seeders;

use App\Models\AvailabilitySlot;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class AvailabilitySlotSeeder extends Seeder
{
    /**
     * Two open slots on each of the next Monday, Tuesday and Wednesday,
     * for every tutor, so booking screens have something to show.
     */
    public function run(): void
    {
        $monday = Carbon::now()->next(Carbon::MONDAY)->startOfDay();
        $times = [['10:00', '11:00'], ['14:00', '15:00']];

        // Only the demo tutors: a real registered tutor's account must not get
        // slots created for it by running the seeder.
        $tutors = User::whereIn('email', [
            'maria.santos@skillink.test',
            'paolo.reyes@skillink.test',
            'angela.cruz@skillink.test',
            'miguel.delatorre@skillink.test',
        ])->where('role', User::ROLE_TUTOR)->get();

        foreach ($tutors as $tutor) {
            foreach ([0, 1, 2] as $dayOffset) {
                foreach ($times as [$from, $to]) {
                    $startsAt = $monday->copy()->addDays($dayOffset)->setTimeFromTimeString($from);

                    AvailabilitySlot::firstOrCreate(
                        ['tutor_id' => $tutor->id, 'starts_at' => $startsAt],
                        ['ends_at' => $startsAt->copy()->setTimeFromTimeString($to), 'is_booked' => false]
                    );
                }
            }
        }

        $this->command->info('Availability slots seeded: '.AvailabilitySlot::count());
    }
}
