<?php

use App\Events\PaletteChanged;
use App\Models\Palette;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Native\Desktop\Facades\Clipboard;
use Native\Desktop\Facades\Window;

new
#[Layout('components.layouts.floating')]
class extends Component
{
    public Palette $palette;

    public int $colorCount = 0;

    protected $listeners = [
        'native:'.PaletteChanged::class => 'onPaletteChanged',
    ];

    public function mount(Palette $palette): void
    {
        $this->palette->load('colors');
        $this->colorCount = $this->palette->colors->count();
    }

    public function onPaletteChanged(int $paletteId): void
    {
        if ($paletteId !== $this->palette->id) {
            return;
        }

        $this->palette->load('colors');
        $newCount = $this->palette->colors->count();

        if ($newCount !== $this->colorCount) {
            $this->colorCount = $newCount;
            $height = 28 + 24 + ($newCount * 44) + (max(0, $newCount - 1) * 8) + 12;
            Window::resize(56, $height, 'floating-palette-'.$this->palette->id);
        }
    }

    public function copyColor(string $color): void
    {
        Clipboard::text($color);
    }

    public function closeWindow(): void
    {
        Window::close('floating-palette-'.$this->palette->id);
    }
};
