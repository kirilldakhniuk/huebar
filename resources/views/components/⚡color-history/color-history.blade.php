<div>
    @if(count($history) > 0)
        <div class="card card-static p-3.5 mb-1.5">
            <h3 class="heading-label mb-2.5">{{ __('History') }}</h3>

            <div
                class="flex flex-wrap gap-1.5"
                wire:sort="reorderHistory"
                wire:sort:group="colors"
                wire:sort:config="{ group: { name: 'colors', pull: 'clone', put: false } }"
            >
                @foreach($history as $color)
                    <button
                        type="button"
                        wire:sort:item="history:{{ $color }}"
                        data-test="color-box"
                        wire:click="copyColor('{{ $color }}')"
                        class="color-swatch size-9 cursor-pointer border-0"
                        style="background-color: {{ $color }}"
                        x-on:contextmenu="Native.contextMenu([
                            {
                                label: 'Copy',
                                accelerator: 'Command+c',
                                click: async () => $wire.copyColor('{{ $color }}'),
                            },
                            {
                                label: 'Delete',
                                accelerator: 'Command+Backspace',
                                click: async () => $wire.remove('{{ $color }}'),
                            },
                        ]);"
                    ></button>
                @endforeach
            </div>
        </div>
    @endif
</div>
