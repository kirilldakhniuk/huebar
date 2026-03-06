<?php

namespace App\Listeners;

use Native\Desktop\Events\AutoUpdater\UpdateNotAvailable;
use Native\Desktop\Facades\Notification;

class SendUpdateNotAvailableNotification
{
    public function handle(UpdateNotAvailable $event): void
    {
        Notification::title("You're up to date")
            ->message("Pigmentor v{$event->version} is the latest version.")
            ->show();
    }
}
