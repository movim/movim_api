<?php

use App\Console\Commands\RefreshServers;
use App\Console\Commands\RefreshServersLocations;
use Illuminate\Support\Facades\Schedule;

Schedule::command(RefreshServers::class)->hourly();
Schedule::command(RefreshServersLocations::class, [60])->daily();
