<?php

use App\Actions\PickColor;
use Livewire\Component;
use Native\Desktop\Facades\Clipboard;

new class extends Component
{
    public function pickColor(): void
    {
        $color = app(PickColor::class)();

        if (! $color) {
            return;
        }

        Clipboard::text($color);

        $this->dispatch('color-picked', color: $color);
    }
};
