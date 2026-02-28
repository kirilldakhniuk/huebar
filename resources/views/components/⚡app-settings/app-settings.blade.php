<div>
    <flux:header class="justify-center">
        <flux:heading size="lg">
            {{ __('Settings') }}
        </flux:heading>
    </flux:header>

    <flux:main class="surface-base p-4">
        <div class="card p-4 mb-3">
            <flux:heading size="sm" class="mb-3">
                {{ __('General') }}
            </flux:heading>

            <div class="flex items-center justify-between mb-3">
                <flux:text size="sm">
                    {{ __('Open at login') }}
                </flux:text>

                <flux:switch wire:model.live="openAtLogin" />
            </div>

            <div class="flex items-center justify-between">
                <flux:text size="sm">
                    {{ __('Always on top') }}
                </flux:text>

                <flux:switch wire:model.live="alwaysOnTop" />
            </div>
        </div>

        <div class="card p-4 mb-3" x-data="{ recording: false }">
            <flux:heading size="sm" class="mb-3">
                {{ __('Shortcuts') }}
            </flux:heading>

            <div class="flex items-center justify-between">
                <flux:text size="sm">
                    {{ __('Pick color') }}
                </flux:text>

                <div class="flex items-center gap-2">
                    <button
                        @click="recording = !recording"
                        @click.outside="recording = false"
                        @keydown.prevent="if (!recording) return; const k = $event.key; if (['Meta','Shift','Alt','Control'].includes(k)) return; const p = []; if ($event.shiftKey) p.push('Shift'); if ($event.metaKey) p.push('CommandOrControl'); if ($event.altKey) p.push('Alt'); if ($event.ctrlKey && !$event.metaKey) p.push('Control'); if (!p.length) return; p.push(k.length === 1 ? k.toUpperCase() : k); recording = false; $wire.updateShortcut(p.join('+'))"
                        class="px-3 py-1 text-xs font-medium rounded-lg border transition-colors"
                        :class="recording
                            ? 'border-accent bg-accent/10 text-white'
                            : 'border-white/10 bg-white/5 text-zinc-300 hover:bg-white/10'"
                    >
                        <span x-show="!recording">{{ $this->shortcutDisplay($shortcut) }}</span>
                        <span x-show="recording" x-cloak>{{ __('Press shortcut...') }}</span>
                    </button>

                    @if ($shortcut !== 'Shift+CommandOrControl+C')
                        <flux:button variant="ghost" size="xs" wire:click="resetShortcut">
                            {{ __('Reset') }}
                        </flux:button>
                    @endif
                </div>
            </div>
        </div>

        <div class="card p-4">
            <flux:heading size="sm" class="mb-3">
                {{ __('History') }}
            </flux:heading>

            <flux:text size="sm" class="text-muted mb-3">
                {{ __('Keep history for') }}
            </flux:text>

            <flux:slider min="1" max="5" wire:model.live="keepHistory">
                @foreach (range(1, 5) as $i)
                    <flux:slider.tick :value="$i">
                        {{ $this->sliderValueToLabel($i) }}
                    </flux:slider.tick>
                @endforeach
            </flux:slider>

            <flux:separator class="my-3" />

            <flux:button wire:show="!historyErased" variant="ghost" size="xs" wire:click="eraseHistory" class="text-red-500! hover:text-red-600! dark:text-red-400!">
                {{ __('Erase History...') }}
            </flux:button>

            <flux:text wire:show="historyErased" size="sm" class="text-green-500! dark:text-green-400!">
                {{ __('History cleared') }}
            </flux:text>
        </div>
    </flux:main>

    <flux:modal name="restart-app" class="min-w-[22rem]" x-on:show-restart-modal.window="$flux.modal('restart-app').show()">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">{{ __('Restart required') }}</flux:heading>
                <flux:text class="mt-2">{{ __('This change requires a restart to take effect.') }}</flux:text>
            </div>
            <div class="flex gap-2">
                <flux:spacer />
                <flux:modal.close>
                    <flux:button variant="ghost">{{ __('Later') }}</flux:button>
                </flux:modal.close>
                <flux:button variant="primary" wire:click="restartApp">{{ __('Restart now') }}</flux:button>
            </div>
        </div>
    </flux:modal>
</div>
