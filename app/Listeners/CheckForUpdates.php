<?php

namespace App\Listeners;

use App\Events\CheckForUpdatesClicked;
use Native\Desktop\Facades\AutoUpdater;

class CheckForUpdates
{
    public function handle(CheckForUpdatesClicked $event): void
    {
        AutoUpdater::checkForUpdates();
    }
}
