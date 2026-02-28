<div class="p-3 surface-base">
    <div
        class="draggable-header cursor-move mb-3 flex justify-center py-1"
        x-on:contextmenu="Native.contextMenu([
            {
                label: 'Close',
                accelerator: 'Command+w',
                click: () => $wire.closeWindow(),
            },
        ])"
    >
        <flux:icon.arrows-pointing-out class="size-5 text-black/30 dark:text-white/40" />
    </div>

    <div class="flex flex-col gap-2 items-center">
        @foreach($palette->colors as $color)
            <button
                wire:key="floating-{{ $color->id }}"
                wire:click="copyColor('{{ $color->hex }}').then(() => window.blur())"
                class="color-swatch size-11 border-0"
                style="background-color: {{ $color->hex }}"
                title="{{ $color->hex }}"
            ></button>
        @endforeach
    </div>
</div>
