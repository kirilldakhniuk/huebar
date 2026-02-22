<?php

namespace App\Listeners;

use App\Actions\PickColor;
use App\Events\ColorPickerTriggered;
use Illuminate\Support\Facades\Cache;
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

        $history = Cache::get('picks-history', []);

        if (! in_array($color, $history)) {
            $history[] = $color;
            Cache::put('picks-history', $history);
        }
    }
}
