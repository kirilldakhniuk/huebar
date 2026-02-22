<?php

namespace App\Actions;

use Illuminate\Support\Facades\Process;

class PickColor
{
    public function __invoke(): ?string
    {
        set_time_limit(0);

        try {
            $result = Process::path(base_path())
                ->timeout(0)
                ->run('bin/color-picker');
        } catch (\Throwable) {
            return null;
        }

        if (! $result->successful()) {
            return null;
        }

        $color = trim($result->output());

        return ! empty($color) ? $color : null;
    }
}
