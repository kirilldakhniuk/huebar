<?php

namespace App\Listeners;

use App\Events\CheckForUpdatesClicked;
use Native\Desktop\Facades\AutoUpdater;
use Native\Desktop\Facades\Notification;

class CheckForUpdates
{
    public function handle(CheckForUpdatesClicked $event): void
    {
        Notification::title('Checking for updates...')
            ->message('Please wait while we check for a new version.')
            ->show();

        AutoUpdater::checkForUpdates();
    }
}
