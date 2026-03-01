<?php

use App\Events\ColorPicked;
use App\Traits\ColorCopyable;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\On;
use Livewire\Attributes\Renderless;
use Livewire\Component;
use Native\Desktop\Events\Settings\SettingChanged;
use Native\Desktop\Facades\Settings;

new class extends Component
{
    use ColorCopyable;

    protected $listeners = [
        'native:'.SettingChanged::class => 'onSettingChanged',
        'native:'.ColorPicked::class => 'addToHistoryFromNative',
    ];

    public $history = [];

    public function mount()
    {
        $this->history = Cache::get('picks-history', []);
    }

    public function setHistory(array $history)
    {
        $this->history = $history;

        Cache::set(
            'picks-history',
            $history,
            $this->setHistoryInterval()
        );
    }

    public function setHistoryInterval()
    {
        return match(Settings::get('keep-history', config('app.keep_history'))) {
            5 => null,
            4 => 31557600,
            3 => 2592000,
            2 => 604800,
            1 => 86400
        };
    }

    public function addToHistoryFromNative($color)
    {
        $this->addToHistory($color);
    }

    #[On('color-picked')]
    public function addToHistory(string $color)
    {
        if (in_array($color, $this->history)) {
            return;
        }

        $this->setHistory(array_merge($this->history, [$color]));
    }

    public function onSettingChanged(): void
    {
        $this->history = Cache::get('picks-history', []);
    }

    #[On('remove-from-history')]
    public function remove($color)
    {
        $this->setHistory(array_values(array_filter($this->history, fn ($c) => $c !== $color)));
    }

    #[Renderless]
    public function reorderHistory($item, $position)
    {
        [$source, $value] = explode(':', $item, 2);

        if ($source !== 'history') {
            return;
        }

        $history = array_values(array_filter($this->history, fn ($c) => $c !== $value));
        array_splice($history, $position, 0, $value);
        $this->setHistory($history);
    }
};
