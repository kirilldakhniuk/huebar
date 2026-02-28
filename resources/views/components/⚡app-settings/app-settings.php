<?php

use App\Events\ColorPickerTriggered;
use Illuminate\Support\Facades\Cache;
use Livewire\Component;
use Native\Desktop\Facades\App;
use Native\Desktop\Facades\GlobalShortcut;
use Native\Desktop\Facades\Settings;

new class extends Component
{
    public $openAtLogin;
    public $alwaysOnTop;
    public $keepHistory;
    public string $shortcut;
    public bool $historyErased = false;

    const DEFAULT_SHORTCUT = 'Shift+CommandOrControl+C';

    public function mount()
    {
        $this->openAtLogin = App::openAtLogin();
        $this->alwaysOnTop = Settings::get('always-on-top', false);
        $this->keepHistory = Settings::get('keep-history', config('app.keep_history'));
        $this->shortcut = Settings::get('color-picker-shortcut', self::DEFAULT_SHORTCUT);
    }

    public function updatedOpenAtLogin($value): void
    {
        App::openAtLogin($value);
    }

    public function updatedAlwaysOnTop($value): void
    {
        Settings::set('always-on-top', $value);
        $this->dispatch('show-restart-modal');
    }

    public function restartApp(): void
    {
        App::relaunch();
    }

    public function updatedKeepHistory($value)
    {
        Settings::set('keep-history', $value);
    }

    public function updateShortcut(string $newShortcut)
    {
        $old = $this->shortcut;

        GlobalShortcut::key($old)->unregister();

        GlobalShortcut::key($newShortcut)
            ->event(ColorPickerTriggered::class)
            ->register();

        Settings::set('color-picker-shortcut', $newShortcut);
        $this->shortcut = $newShortcut;
    }

    public function resetShortcut()
    {
        $this->updateShortcut(self::DEFAULT_SHORTCUT);
    }

    public function shortcutDisplay(string $shortcut): string
    {
        return str($shortcut)
            ->replace('CommandOrControl', "\u{2318}")
            ->replace('Shift', "\u{21E7}")
            ->replace('Alt', "\u{2325}")
            ->replace('Control', "\u{2303}")
            ->replace('+', '')
            ->toString();
    }

    public function sliderValueToLabel($value)
    {
        return match($value) {
            5 => 'Forever',
            4 => 'Year',
            3 => 'Month',
            2 => 'Week',
            1 => 'Day'
        };
    }

    public function eraseHistory(): void
    {
        Cache::forget('picks-history');
        Settings::set('history-cleared-at', now()->timestamp);

        $this->historyErased = true;
    }
};
