<?php

use Livewire\Component;

new class extends Component {
    //
};
?>

<div>
    <flux:header>
        <livewire:toolbar />
    </flux:header>

    <flux:main class="surface-base px-4 pb-4 pt-2">
        <livewire:color-history />

        <livewire:palettes-view />
    </flux:main>

    <livewire:palette-panel />
</div>
