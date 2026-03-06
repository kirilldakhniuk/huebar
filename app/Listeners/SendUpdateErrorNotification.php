<?php

namespace App\Listeners;

use Native\Desktop\Events\AutoUpdater\Error;
use Native\Desktop\Facades\Notification;

class SendUpdateErrorNotification
{
    public function handle(Error $event): void
    {
        Notification::title('Update check failed')
            ->message('Could not check for updates.')
            ->show();
    }
}
