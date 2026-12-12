<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('weather:fetch')]
#[Description('Fetch and update current weather and 5-day forecasts for Bulgarian cities.')]
class FetchWeatherData extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        //
    }
}
