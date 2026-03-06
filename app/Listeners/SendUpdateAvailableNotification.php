<?php

namespace App\Listeners;

use Native\Desktop\Events\AutoUpdater\UpdateAvailable;
use Native\Desktop\Facades\Notification;

class SendUpdateAvailableNotification
{
    public function handle(UpdateAvailable $event): void
    {
        Notification::title('Update available')
            ->message("Version {$event->version} is being downloaded.")
            ->show();
    }
}
