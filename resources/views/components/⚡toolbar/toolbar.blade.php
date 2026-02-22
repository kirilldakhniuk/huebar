<div class="flex justify-between items-center w-full py-2 px-1 mt-3">
    <flux:button
        @click="new EyeDropper().open().then(r => $wire.pickColor(r.sRGBHex)).catch(e => {})"
        variant="ghost"
        size="sm"
        icon="pipette"
        square
        tooltip="Pick Color"
    />

    <flux:button
        x-on:click="$dispatch('create-palette-panel')"
        data-test="add-new-palette"
        variant="filled"
        size="sm"
        icon="plus"
    >
        {{ __('New Palette') }}
    </flux:button>
</div>
