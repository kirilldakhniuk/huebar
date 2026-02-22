<?php

use Illuminate\Support\Facades\Process;
use Livewire\Component;
use Native\Desktop\Facades\Clipboard;

new class extends Component
{
    public function pickColor(): void
    {
        set_time_limit(0);

        try {
            $result = Process::path(base_path())
                ->timeout(0)
                ->run('bin/color-picker');
        } catch (\Throwable) {
            return;
        }

        if (! $result->successful()) {
            return;
        }

        $color = trim($result->output());

        if (empty($color)) {
            return;
        }

        Clipboard::text($color);

        $this->dispatch('color-picked', color: $color);
    }
};
