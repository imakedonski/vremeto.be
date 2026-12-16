<?php

namespace App\Console\Commands;

use App\Models\Location;
use App\Models\Municipality;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

#[Signature('import:locations')]
#[Description('Import Bulgarian locations from NSI')]
class ImportLocations extends Command
{
    private string $url = 'https://www.nsi.bg/nrnm/ekatte/territorial-units/json';
    /**
     * Execute the console command.
     */
    public function handle()
    {
        try {
            $response = Http::timeout(30)->acceptJson()->get($this->url)->throw();
            $locations = $response->json();

            if (! is_array($locations)) {
                $this->error('Invalid response from NSI');

                return self::FAILURE;
            }

            $locations = collect($locations)->filter(fn (array $location): bool => isset($location['obshtina']));
            $municipalities = Municipality::with('region')->get()->keyBy('code');

            foreach ($locations as $location) {
                $municipality = $municipalities->get($location['obshtina']);

                if (! $municipality) {
                    continue;
                }

                $slug = $location['name'] === 'София' ? 'sofia' : Str::slug(
                  $location['name'] === $municipality->region->name
                  ? $location['name']
                  : $location['name'] . '-' . $municipality->region->name
                );

                Location::updateOrCreate(
                    ['slug' => $slug],
                    [
                        'name' => $location['name'],
                        'municipality_id' => $municipality->id,
                        'ekatte_id' => $location['ekatte'],
                        'slug' => $slug,
                        'altitude' => $location['altitude'],
                    ],
                );
            }

            return self::SUCCESS;
        } catch(ConnectionException $e) {
            Log::error($e->getMessage());

            $this->error('Could not connect to NSI');

            return self::FAILURE;
        } catch(RequestException $e) {
            Log::error($e->getMessage());

            $this->error('Could not fetch locations from NSI');

            return self::FAILURE;
        }
    }
}
