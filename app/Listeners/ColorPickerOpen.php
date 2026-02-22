<?php

namespace App\Listeners;

use App\Actions\PickColor;
use App\Events\ColorPicked;
use App\Events\ColorPickerTriggered;
use Native\Desktop\Facades\Clipboard;

class ColorPickerOpen
{
    public function handle(ColorPickerTriggered $event): void
    {
        $color = app(PickColor::class)();

        if (! $color) {
            return;
        }

        Clipboard::text($color);

        event(new ColorPicked($color));
    }
}
