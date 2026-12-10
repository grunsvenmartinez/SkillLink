<?php

namespace App\Console\Commands;

use App\Support\BadgeAwarder;
use Illuminate\Console\Command;

class BackfillBadges extends Command
{
    protected $signature = 'badges:backfill';

    protected $description = 'Give a badge for every completed session that does not have one yet';

    public function handle(): int
    {
        $count = BadgeAwarder::backfill();

        $this->info($count === 0
            ? 'Nothing to do: every completed session already has its badge.'
            : 'Badges given: '.$count);

        return self::SUCCESS;
    }
}
