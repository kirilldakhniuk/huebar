<?php

namespace App\Listeners;

use App\Events\ContactSupportClicked;
use Native\Desktop\Facades\Window;

class ContactSupportWindowOpen
{
    public function handle(ContactSupportClicked $event): void
    {
        Window::open('contact-support')
            ->titleBarHidden()
            ->resizable(false)
            ->movable(true)
            ->transparent()
            ->vibrancy('sidebar')
            ->width(500)
            ->height(500)
            ->url(route('contact.support'));
    }
}
