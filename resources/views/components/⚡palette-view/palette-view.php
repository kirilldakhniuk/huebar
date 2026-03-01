<?php

use App\Events\PaletteChanged;
use App\Models\Color;
use App\Models\Palette;
use App\Traits\ColorCopyable;
use Livewire\Attributes\Renderless;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Native\Desktop\Facades\Window;

new class extends Component
{
    use ColorCopyable;

    protected $listeners = [
        'palette-refresh' => '$refresh'
    ];

    public Palette $palette;

    #[Validate('required')]
    public $title = '';

    public function mount(Palette $palette): void
    {
        $this->palette = $palette->load('colors');

        $this->title = $this->palette->title;
    }

    #[Renderless]
    public function save()
    {
        $this->validate();

        $this->palette->update([
            'title' => $this->title,
        ]);
    }

    #[Renderless]
    public function moveColor($item, $position)
    {
        [$source, $value] = explode(':', $item, 2);

        if ($source === 'history') {
            $color = Color::firstOrCreate(['hex' => $value]);

            $color->addToPalette($this->palette, $position);

            $this->dispatch('remove-from-history', color: $value);
        } else {
            $sourcePalette = Palette::findOrFail($source);

            $color = $sourcePalette
                ->colors()
                ->withPivot('position')
                ->where('colors.id', $value)
                ->firstOrFail();

            $color->moveInto($this->palette, $position);
        }

        $this->dispatch('palette-refresh');
        PaletteChanged::dispatch($this->palette->id);
    }

    public function remove(Color $color): void
    {
        $this->palette->colors()->detach($color->id);

        $this->dispatch('palette-refresh');
        PaletteChanged::dispatch($this->palette->id);
    }

    public function edit()
    {
        return to_route('palettes.edit', $this->palette->id);
    }

    public function delete(): void
    {
        $this->palette->delete();

        $this->dispatch('load-palettes');
    }

    public function openFloatingWindow(): void
    {
        $colorCount = $this->palette->colors()->count();
        // header (28px) + padding top/bottom (24px) + colors (44px each + 8px gap between)
        $height = 28 + 24 + ($colorCount * 44) + (max(0, $colorCount - 1) * 8) + 12;

        Window::open('floating-palette-'.$this->palette->id)
            ->titleBarHidden()
            ->trafficLightsHidden()
            ->vibrancy('sidebar')
            ->showDevTools(false)
            ->webPreferences(['devTools' => false])
            ->resizable(false)
            ->alwaysOnTop()
            ->width(56)
            ->height($height)
            ->url(route('floating.palette', $this->palette));
    }
};
