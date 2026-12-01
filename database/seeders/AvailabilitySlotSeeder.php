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

        $tutors = User::where('role', User::ROLE_TUTOR)->where('is_active', true)->get();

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
