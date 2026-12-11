<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('locations:sync')]
#[Description('Synchronize Bulgarian administrative locations')]
class SyncLocations extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->call('import:regions');
        $this->call('import:municipalities');
        $this->call('import:locations');

        $this->info('Locations synchronized successfully.');
    }
}
