<?php

namespace App\Listeners;

use Native\Desktop\Events\AutoUpdater\UpdateDownloaded;
use Native\Desktop\Facades\Notification;

class SendUpdateNotification
{
    public function handle(UpdateDownloaded $event): void
    {
        Notification::title('Update ready')
            ->message("Version {$event->version} has been downloaded.")
            ->reference('update-downloaded')
            ->addAction('Update & Restart')
            ->show();
    }
}
