<?php

namespace App\Console\Commands;

use App\Models\Municipality;
use App\Models\Region;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

#[Signature('import:municipalities')]
#[Description('Import Bulgarian municipalities from NSI')]
class ImportMunicipalities extends Command
{
    private readonly string $url = 'https://www.nsi.bg/nrnm/ekatte/municipalities/json';
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        try {
            $response = Http::timeout(30)->acceptJson()->get($this->url)->throw();
            $municipalities = $response->json();

            if (! is_array($municipalities)) {
                $this->error('Invalid response from NSI');

                return self::FAILURE;
            }

            $municipalities = collect($municipalities)->filter(fn (array $item): bool => isset($item['obshtina']));
            $regions = Region::pluck('id', 'code');

            foreach ($municipalities as $municipality) {
                $regionCode = Str::upper(Str::substr($municipality['obshtina'], 0, 3));
                $regionId = $regions->get($regionCode);

                Municipality::updateOrCreate(
                    ['code' => $municipality['obshtina']],
                    [
                        'region_id' => $regionId,
                        'name' => $municipality['name']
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

            $this->error('Could not fetch municipalities from NSI');

            return self::FAILURE;
        }
    }
}
