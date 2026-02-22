<div>
    <div wire:sort="movePalette" class="space-y-1.5">
        @forelse($palettes as $palette)
            <livewire:palette-view
                :$palette
                wire:key="{{ $palette->id }}"
                wire:sort:item="{{ $palette->id }}"
            />
        @empty
            <div class="flex flex-col items-center justify-center py-12 text-center">
                <flux:icon.swatch class="size-8 text-zinc-300 dark:text-zinc-600 mb-3" />
                <flux:text size="sm" class="text-muted">{{ __('No palettes yet') }}</flux:text>
            </div>
        @endforelse
    </div>
</div>
