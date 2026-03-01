<?php

namespace App\Listeners;

use Native\Desktop\Events\Notifications\NotificationActionClicked;
use Native\Desktop\Facades\AutoUpdater;

class InstallUpdate
{
    public function handle(NotificationActionClicked $event): void
    {
        if ($event->reference !== 'update-downloaded') {
            return;
        }

        AutoUpdater::quitAndInstall();
    }
}
