<?php

namespace App\Console\Commands;

use App\Helpers\Utils;
use App\Server;
use Illuminate\Console\Command;
use Stevebauman\Location\Facades\Location;

class RefreshServersLocations extends Command
{
    protected $signature = 'app:refresh-servers-locations';
    protected $description = 'Refresh the registered servers locations';

    public function handle()
    {
        foreach (Server::get() as $server) {

            $position = Location::get(gethostbyname($server->domain));
            $countryRegions = Utils::getCountryRegions();

            if ($position == false) {
                continue;
            }

            if ($position->countryName) {
                $server->country = $position->countryName;

                if (isset($countryRegions[$position->countryCode])) {
                    $server->region = $countryRegions[$position->countryCode];
                }

                $server->save();

                $this->info($server->domain . ' refreshed ' . (string)$server->country . ' ' . (string)$server->region);
            }
        }
    }
}
