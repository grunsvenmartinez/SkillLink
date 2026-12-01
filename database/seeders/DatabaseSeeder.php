<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application database.
     *
     * Order matters: subjects exist before tutors link to them, and both exist
     * before availability slots are opened.
     */
    public function run(): void
    {
        $this->call([
            SubjectSeeder::class,
            UserSeeder::class,
            AvailabilitySlotSeeder::class,
            DemoActivitySeeder::class,
        ]);
    }
}
