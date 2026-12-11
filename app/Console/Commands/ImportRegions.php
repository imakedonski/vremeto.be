<?php

namespace App\Console\Commands;

use App\Models\Region;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

#[Signature('import:regions')]
#[Description('Import Bulgarian regions from NSI')]
class ImportRegions extends Command
{
    private readonly string $url = 'https://www.nsi.bg/nrnm/ekatte/regions/json';
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        try {
            $response = Http::timeout(30)->acceptJson()->get($this->url)->throw();
            $regions = $response->json();

            if (! is_array($regions)) {
                $this->error('Invalid response from NSI');

                return self::FAILURE;
            }

            $regions = collect($regions)->filter(fn (array $item): bool => isset($item['oblast']));

            foreach ($regions as $region) {
                Region::updateOrCreate(
                    ['code' => $region['oblast']],
                    ['name' => $region['name']],
                );
            }

            return self::SUCCESS;
        } catch(ConnectionException $e) {
            Log::error($e->getMessage());

            $this->error('Could not connect to NSI');

            return self::FAILURE;
        } catch(RequestException $e) {
            Log::error($e->getMessage());

            $this->error('Could not fetch regions from NSI');

            return self::FAILURE;
        }
    }
}
